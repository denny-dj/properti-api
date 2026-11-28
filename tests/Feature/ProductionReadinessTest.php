<?php

namespace Tests\Feature;

use App\Enums\PartnerType;
use App\Livewire\Admin\PayoutManager;
use App\Livewire\Profile\ProfileSettings;
use App\Models\ArchitectPortfolio;
use App\Models\PartnerProfile;
use App\Models\PortfolioImage;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\Transaction;
use App\Models\User;
use App\Notifications\EventNotification;
use App\Notifications\ResetPasswordNotification;
use App\Notifications\VerifyEmailNotification;
use App\Repositories\Contracts\ConciergeTransactionRepositoryInterface;
use App\Services\DeliverableService;
use Database\Seeders\RoleSeeder;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class ProductionReadinessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        Storage::fake('public');
    }

    private function architect(array $attributes = []): User
    {
        return User::factory()->partner(PartnerType::Architect)->create($attributes);
    }

    private function transaction(User $buyer, User $partner, array $attributes = []): Transaction
    {
        return Transaction::create($attributes + [
            'code' => 'TRX-PR-'.strtoupper(Str::random(8)),
            'user_id' => $buyer->id,
            'payee_id' => $partner->id,
            'type' => 'architect_blueprint',
            'description' => 'Paket desain uji',
            'amount' => 5_000_000,
            'platform_fee' => 625_000,
            'net_partner_amount' => 4_375_000,
            'status' => 'paid',
            'gateway' => 'midtrans',
            'paid_at' => now()->subDays(12),
        ]);
    }

    private function sentLink(User $buyer, User $partner, int $daysAgo, array $attributes = []): Transaction
    {
        return $this->transaction($buyer, $partner, $attributes + [
            'deliverable_link' => 'https://drive.google.com/drive/folders/uji',
            'deliverable_submitted_at' => now()->subDays($daysAgo),
        ]);
    }

    // =========================================================== 1. Rekening bank mitra

    public function test_partner_saves_the_bank_account_after_confirming_the_password(): void
    {
        Notification::fake();
        $architect = $this->architect(['password' => 'Rahasia123']);

        $component = Livewire::actingAs($architect)->test(ProfileSettings::class)
            ->call('setTab', 'bisnis')
            ->set('bank_name', 'BCA')
            ->set('bank_account_number', '123-456-7890')
            ->set('bank_account_holder', 'Studio Garis Uji, PT')
            ->assertSee('Kata sandi Anda');                                     // kolom konfirmasi muncul saat rekening berubah

        $component->call('saveBusiness')->assertHasErrors(['bankPassword']);
        $component->set('bankPassword', 'salah')->call('saveBusiness')->assertHasErrors(['bankPassword']);
        $this->assertFalse($architect->partnerProfile->fresh()->hasBankAccount());

        $component->set('bankPassword', 'Rahasia123')->call('saveBusiness')
            ->assertHasNoErrors()
            ->assertSet('bank_account_number', '1234567890')                    // disimpan sebagai digit bersih
            ->assertSee('rekening pencairan berhasil disimpan');

        $profile = $architect->partnerProfile->fresh();
        $this->assertSame('BCA', $profile->bank_name);
        $this->assertSame('1234567890', $profile->bank_account_number);
        $this->assertSame('Studio Garis Uji, PT', $profile->bank_account_holder);
        $this->assertTrue($profile->hasBankAccount());
        $this->assertSame('******7890', $profile->maskedAccountNumber());
        $this->assertNotNull($profile->bank_account_updated_at);

        Notification::assertSentTo($architect, EventNotification::class, fn ($n) => $n->subject === 'Rekening pencairan diubah');
    }

    public function test_bank_account_validation_is_clean_and_all_or_nothing(): void
    {
        $architect = $this->architect();

        $fresh = fn () => Livewire::actingAs($architect)->test(ProfileSettings::class)->call('setTab', 'bisnis')
            ->set('bank_name', 'BCA')->set('bank_account_holder', 'Studio Garis');

        $fresh()->set('bank_account_number', 'abcdef')->call('saveBusiness')->assertHasErrors(['bank_account_number']);
        $fresh()->set('bank_account_number', '1234ABCD')->call('saveBusiness')->assertHasErrors(['bank_account_number']);
        $fresh()->set('bank_account_number', '12345')->call('saveBusiness')->assertHasErrors(['bank_account_number']);           // < 6 digit
        $fresh()->set('bank_account_number', str_repeat('1', 31))->call('saveBusiness')->assertHasErrors(['bank_account_number']); // > 30 digit
        $fresh()->set('bank_account_number', '1234567890')->set('bank_account_holder', '<script>alert(1)</script>')
            ->call('saveBusiness')->assertHasErrors(['bank_account_holder']);

        // salah satu diisi -> ketiganya wajib
        Livewire::actingAs($architect)->test(ProfileSettings::class)->call('setTab', 'bisnis')
            ->set('bank_name', 'BCA')->call('saveBusiness')
            ->assertHasErrors(['bank_account_number', 'bank_account_holder']);

        $this->assertFalse($architect->partnerProfile->fresh()->hasBankAccount());
    }

    public function test_unchanged_bank_needs_no_password_and_it_can_be_cleared(): void
    {
        Notification::fake();
        $architect = $this->architect(['password' => 'Rahasia123']);
        $architect->partnerProfile->update([
            'bank_name' => 'Mandiri', 'bank_account_number' => '9876543210', 'bank_account_holder' => 'Studio Garis',
            'bank_account_updated_at' => now()->subMonth(),
        ]);
        $stamp = $architect->partnerProfile->fresh()->bank_account_updated_at;

        $component = Livewire::actingAs($architect)->test(ProfileSettings::class)->call('setTab', 'bisnis')
            ->assertSet('bank_account_number', '9876543210')
            ->set('city', 'Malang')->call('saveBusiness')->assertHasNoErrors();         // rekening tidak berubah

        $this->assertSame('Malang', $architect->partnerProfile->fresh()->city);
        $this->assertTrue($stamp->equalTo($architect->partnerProfile->fresh()->bank_account_updated_at));
        Notification::assertNothingSent();

        $component->set('bank_name', '')->set('bank_account_number', '')->set('bank_account_holder', '')
            ->call('saveBusiness')->assertHasErrors(['bankPassword']);                   // menghapus rekening juga butuh kata sandi

        $component->set('bankPassword', 'Rahasia123')->call('saveBusiness')->assertHasNoErrors();
        $this->assertFalse($architect->partnerProfile->fresh()->hasBankAccount());
        $this->assertNull($architect->partnerProfile->fresh()->bank_account_number);
    }

    public function test_masked_account_number_helper(): void
    {
        $profile = new PartnerProfile(['bank_name' => 'BCA', 'bank_account_number' => '1234567890', 'bank_account_holder' => 'X']);
        $this->assertSame('******7890', $profile->maskedAccountNumber());
        $this->assertTrue($profile->hasBankAccount());

        $this->assertNull((new PartnerProfile())->maskedAccountNumber());
        $this->assertFalse((new PartnerProfile(['bank_name' => 'BCA']))->hasBankAccount());
    }

    public function test_admin_payout_panel_shows_the_partner_bank_account_and_flags_recent_changes(): void
    {
        $buyer = User::factory()->buyer()->create();
        $withBank = $this->architect();
        $withBank->partnerProfile->update([
            'bank_name' => 'BCA', 'bank_account_number' => '1234567890', 'bank_account_holder' => 'Studio Garis Uji',
            'bank_account_updated_at' => now()->subHour(),
        ]);
        $noBank = $this->architect();

        foreach ([$withBank, $noBank] as $partner) {
            $this->sentLink($buyer, $partner, 3, ['client_confirmed_at' => now()]);
        }

        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)->test(PayoutManager::class)
            ->assertSee('BCA')
            ->assertSee('1234567890')
            ->assertSee('Studio Garis Uji')
            ->assertSee('Rekening diubah')                              // baru diubah: waspada sebelum transfer
            ->assertSee('belum mengisi rekening pencairan');

        $withBank->partnerProfile->update(['bank_account_updated_at' => now()->subDays(30)]);

        Livewire::actingAs($admin)->test(PayoutManager::class)->assertDontSee('Rekening diubah');
    }

    // =========================================================== 2. Etalase publik mitra

    public function test_property_page_shows_the_developer_brand_identity(): void
    {
        $seller = User::factory()->partner(PartnerType::Seller)->create();
        $seller->partnerProfile->update([
            'business_name' => 'PT Griya Etalase', 'city' => 'Depok', 'license_number' => 'SIUP-777',
            'description' => 'Pengembang hunian ramah keluarga.', 'portfolio_url' => 'https://griya.example.com/proyek',
        ]);
        $property = Property::factory()->published()->create(['partner_id' => $seller->id]);

        $this->get('/properti/'.$property->slug)
            ->assertOk()
            ->assertSee('PT Griya Etalase')
            ->assertSee('Terverifikasi')
            ->assertSee('Depok')
            ->assertSee('SIUP-777')
            ->assertSee('Pengembang hunian ramah keluarga.')
            ->assertSee('href="https://griya.example.com/proyek"', false)
            ->assertSee('rel="noopener noreferrer nofollow"', false)
            ->assertSee('data:image/svg+xml;base64', false);            // logo cadangan inisial

        // data lama dengan skema berbahaya tidak pernah dijadikan tautan
        $seller->partnerProfile->update(['portfolio_url' => 'javascript:alert(1)']);
        $this->get('/properti/'.$property->slug)->assertOk()->assertDontSee('javascript:alert', false);
    }

    public function test_portfolio_page_shows_the_studio_identity_with_its_logo(): void
    {
        $architect = $this->architect();
        $architect->partnerProfile->update([
            'business_name' => 'Studio Garis Etalase', 'license_number' => 'IAI-2026-01', 'logo' => 'logos/studio.png',
            'description' => 'Desain yang jujur terhadap material.',
        ]);
        $portfolio = ArchitectPortfolio::factory()->published()->create(['user_id' => $architect->id]);

        $this->get('/portofolio/'.$portfolio->slug)
            ->assertOk()
            ->assertSee('Studio Garis Etalase')
            ->assertSee('Terverifikasi')
            ->assertSee('No. IAI / Registrasi')
            ->assertSee('IAI-2026-01')
            ->assertSee('Desain yang jujur terhadap material.')
            ->assertSee(Storage::disk('public')->url('logos/studio.png'), false);
    }

    // =========================================================== 3. Scheduler

    public function test_expire_command_marks_only_overdue_pending_transactions_and_audits_them(): void
    {
        $buyer = User::factory()->buyer()->create();
        $partner = $this->architect();

        $overdue = $this->transaction($buyer, $partner, ['status' => 'pending', 'expires_at' => now()->subHour()]);
        $future = $this->transaction($buyer, $partner, ['status' => 'pending', 'expires_at' => now()->addHour()]);
        $noExpiry = $this->transaction($buyer, $partner, ['status' => 'pending', 'expires_at' => null]);
        $paid = $this->transaction($buyer, $partner, ['status' => 'paid', 'expires_at' => now()->subHour()]);

        Log::spy();

        $this->artisan('concierge:expire-transactions')->expectsOutputToContain('1 transaksi dikedaluwarsakan')->assertSuccessful();

        $this->assertSame('expired', $overdue->fresh()->status->value);
        $this->assertSame('pending', $future->fresh()->status->value);
        $this->assertSame('pending', $noExpiry->fresh()->status->value);
        $this->assertSame('paid', $paid->fresh()->status->value);

        Log::shouldHaveReceived('info')
            ->withArgs(fn ($message, $context = []) => $message === 'transactions.expired' && ($context['code'] ?? null) === $overdue->code)
            ->once();

        $this->artisan('concierge:expire-transactions')->expectsOutputToContain('0 transaksi dikedaluwarsakan');   // idempoten
    }

    public function test_expire_command_dry_run_changes_nothing(): void
    {
        $overdue = $this->transaction(User::factory()->buyer()->create(), $this->architect(), ['status' => 'pending', 'expires_at' => now()->subMinute()]);

        $this->artisan('concierge:expire-transactions --dry-run')
            ->expectsOutputToContain($overdue->code)
            ->expectsOutputToContain('1 transaksi akan dikedaluwarsakan')
            ->assertSuccessful();

        $this->assertSame('pending', $overdue->fresh()->status->value);
    }

    public function test_auto_release_confirms_only_eligible_design_transactions(): void
    {
        Notification::fake();
        Log::spy();

        $buyer = User::factory()->buyer()->create();
        $partner = $this->architect();

        $due = $this->sentLink($buyer, $partner, 8);
        $dueCustom = $this->sentLink($buyer, $partner, 9, ['type' => 'architect_custom']);
        $recent = $this->sentLink($buyer, $partner, 3);
        $confirmed = $this->sentLink($buyer, $partner, 10, ['client_confirmed_at' => now()->subDays(9)]);
        $disputed = $this->sentLink($buyer, $partner, 10, ['needs_review' => true]);
        $noLink = $this->transaction($buyer, $partner);
        $unpaid = $this->sentLink($buyer, $partner, 10, ['status' => 'pending']);
        $property = $this->sentLink($buyer, $partner, 10, ['type' => 'property_booking_fee']);

        $this->artisan('concierge:auto-release-escrow')->expectsOutputToContain('2 transaksi dilepas otomatis')->assertSuccessful();

        $this->assertNotNull($due->fresh()->client_confirmed_at);
        $this->assertNotNull($dueCustom->fresh()->client_confirmed_at);
        $this->assertNull($recent->fresh()->client_confirmed_at);                 // belum 7 hari
        $this->assertNull($disputed->fresh()->client_confirmed_at);               // sedang ditinjau
        $this->assertNull($noLink->fresh()->client_confirmed_at);
        $this->assertNull($unpaid->fresh()->client_confirmed_at);
        $this->assertNull($property->fresh()->client_confirmed_at);               // bukan transaksi desain
        $this->assertTrue($confirmed->fresh()->client_confirmed_at->lessThan(now()->subDays(8)));   // tidak ditimpa

        // dana masuk saldo yang dapat dicairkan: 2 transaksi baru dilepas + 1 yang memang sudah dikonfirmasi pembeli
        $balance = app(ConciergeTransactionRepositoryInterface::class)->balanceFor($partner->id);
        $this->assertEqualsWithDelta(13_125_000, $balance['released'], 0.01);

        Notification::assertSentTo($buyer, EventNotification::class, fn ($n) => $n->subject === 'Dana desain dilepas otomatis ke mitra');
        Notification::assertSentTo($partner, EventNotification::class, fn ($n) => $n->subject === 'Dana dilepas otomatis ke saldo Anda');
        Log::shouldHaveReceived('info')
            ->withArgs(fn ($message, $context = []) => $message === 'escrow.auto_released' && ($context['code'] ?? null) === $due->code)
            ->once();

        $this->artisan('concierge:auto-release-escrow')->expectsOutputToContain('0 transaksi dilepas otomatis');       // idempoten
    }

    public function test_auto_release_respects_dry_run_and_the_configured_number_of_days(): void
    {
        $buyer = User::factory()->buyer()->create();
        $partner = $this->architect();
        $threeDays = $this->sentLink($buyer, $partner, 3);

        $this->artisan('concierge:auto-release-escrow --dry-run')->expectsOutputToContain('0 transaksi akan dilepas otomatis');
        $this->artisan('concierge:auto-release-escrow --days=20')->expectsOutputToContain('0 transaksi dilepas otomatis');

        config(['concierge.escrow_auto_release_days' => 2]);
        $this->artisan('concierge:auto-release-escrow --dry-run')
            ->expectsOutputToContain($threeDays->code)
            ->expectsOutputToContain('1 transaksi akan dilepas otomatis');
        $this->assertNull($threeDays->fresh()->client_confirmed_at);               // dry-run tidak menyimpan

        $this->artisan('concierge:auto-release-escrow')->expectsOutputToContain('1 transaksi dilepas otomatis (batas 2 hari)');
        $this->assertNotNull($threeDays->fresh()->client_confirmed_at);
    }

    public function test_sending_the_deliverable_link_stamps_the_submission_time_used_by_auto_release(): void
    {
        $partner = $this->architect();
        $transaction = $this->transaction(User::factory()->buyer()->create(), $partner);
        $this->assertNull($transaction->deliverable_submitted_at);

        app(DeliverableService::class)->submit($transaction, $partner, 'https://drive.google.com/drive/folders/abc123');

        $this->assertNotNull($transaction->fresh()->deliverable_submitted_at);
    }

    public function test_both_commands_are_registered_in_the_scheduler(): void
    {
        Artisan::call('schedule:list');
        $output = Artisan::output();

        $this->assertStringContainsString('concierge:expire-transactions', $output);
        $this->assertStringContainsString('concierge:auto-release-escrow', $output);
    }

    // =========================================================== 4. Halaman legal

    public function test_legal_pages_are_public_and_use_configured_identity(): void
    {
        config(['concierge.legal.company_name' => 'PT Platform Uji', 'concierge.legal.contact_email' => 'legal@platform-uji.test', 'concierge.escrow_auto_release_days' => 9]);

        $this->get('/syarat-ketentuan')->assertOk()->assertSee('Syarat & Ketentuan')->assertSee('PT Platform Uji')->assertSee('legal@platform-uji.test');
        $this->get('/kebijakan-privasi')->assertOk()->assertSee('Kebijakan Privasi')->assertSee('Pelindungan Data Pribadi');
        $this->get('/kebijakan-refund')->assertOk()->assertSee('Kebijakan Refund')->assertSee('9 hari')->assertSee('hari kerja');

        $this->assertSame('/syarat-ketentuan', route('legal.terms', [], false));
        $this->assertSame('/kebijakan-privasi', route('legal.privacy', [], false));
        $this->assertSame('/kebijakan-refund', route('legal.refund', [], false));
    }

    public function test_legal_pages_flag_unreviewed_drafts_until_switched_off(): void
    {
        config(['concierge.legal.draft_notice' => true]);
        $this->get('/kebijakan-refund')->assertOk()->assertSee('Dokumen ini adalah draf');

        config(['concierge.legal.draft_notice' => false]);
        $this->get('/kebijakan-refund')->assertOk()->assertDontSee('Dokumen ini adalah draf');
    }

    public function test_preflight_reminds_to_complete_the_legal_identity(): void
    {
        config(['concierge.legal' => ['company_name' => null, 'company_address' => null, 'contact_email' => null, 'draft_notice' => true]]);
        Artisan::call('app:preflight');
        $this->assertMatchesRegularExpression('/PERINGATAN\s*\|\s*Halaman legal/', Artisan::output());

        config(['concierge.legal' => ['company_name' => 'PT Uji', 'company_address' => 'Jl. Uji 1', 'contact_email' => 'a@uji.test', 'draft_notice' => false]]);
        Artisan::call('app:preflight');
        $this->assertMatchesRegularExpression('/OK\s*\|\s*Halaman legal/', Artisan::output());
    }

    // =========================================================== 5. OpenGraph & antrean

    private function assertLayoutHasMetaStack(): void
    {
        $layout = file_get_contents(resource_path('views/components/layouts/app.blade.php'));

        $this->assertStringContainsString(
            "@stack('meta')",
            $layout,
            "Sisipkan @stack('meta') di <head> layout publik (lihat docs/SNIPPET-LAYOUT.md).",
        );
    }

    public function test_property_page_renders_opengraph_tags_for_link_previews(): void
    {
        $this->assertLayoutHasMetaStack();

        $property = Property::factory()->published()->create([
            'title' => 'Rumah OG Uji', 'price' => 850_000_000, 'bedrooms' => 3, 'bathrooms' => 2, 'land_area' => 90, 'city' => 'Depok', 'province' => 'Jawa Barat',
        ]);
        PropertyImage::create(['property_id' => $property->id, 'path' => 'properties/og-uji.jpg', 'is_cover' => true, 'sort_order' => 1]);
        $expectedImage = url(Storage::disk('public')->url('properties/og-uji.jpg'));

        $this->get('/properti/'.$property->slug)
            ->assertOk()
            ->assertSee('<meta property="og:title" content="Rumah OG Uji">', false)
            ->assertSee('<meta property="og:image" content="'.$expectedImage.'">', false)
            ->assertSee('<meta property="og:type" content="website">', false)
            ->assertSee('<meta property="og:url" content="'.url('/properti/'.$property->slug).'">', false)
            ->assertSee('<meta name="twitter:card" content="summary_large_image">', false)
            ->assertSee('property="og:description" content="Rp 850.000.000 · 3 KT · 2 KM', false)
            ->assertSee('Depok, Jawa Barat', false);
    }

    public function test_portfolio_page_renders_opengraph_tags_with_the_rab_estimate(): void
    {
        $this->assertLayoutHasMetaStack();

        $portfolio = ArchitectPortfolio::factory()->published()->create([
            'title' => 'Desain OG Uji', 'estimated_rab' => 300_000_000, 'area_sqm' => 100,
        ]);
        PortfolioImage::create(['portfolio_id' => $portfolio->id, 'image_path' => 'portfolios/1/og.jpg', 'is_cover' => true]);
        $expectedImage = url(Storage::disk('public')->url('portfolios/1/og.jpg'));

        $this->get('/portofolio/'.$portfolio->slug)
            ->assertOk()
            ->assertSee('<meta property="og:title" content="Desain OG Uji">', false)
            ->assertSee('<meta property="og:image" content="'.$expectedImage.'">', false)
            ->assertSee('property="og:description" content="Estimasi RAB Rp 270 Jt – Rp 330 Jt', false)
            ->assertSee('<meta name="twitter:card" content="summary_large_image">', false);
    }

    public function test_opengraph_falls_back_to_the_default_image_or_a_small_card(): void
    {
        $this->assertLayoutHasMetaStack();

        $property = Property::factory()->published()->create(['title' => 'Rumah Tanpa Foto Uji']);

        $this->get('/properti/'.$property->slug)
            ->assertOk()
            ->assertDontSee('property="og:image"', false)
            ->assertSee('<meta name="twitter:card" content="summary">', false);

        config(['concierge.og.default_image' => 'https://cdn.example.com/bawaan.jpg']);

        $this->get('/properti/'.$property->slug)
            ->assertOk()
            ->assertSee('<meta property="og:image" content="https://cdn.example.com/bawaan.jpg">', false)
            ->assertSee('<meta name="twitter:card" content="summary_large_image">', false);
    }

    public function test_email_notifications_are_queued_in_production(): void
    {
        foreach ([VerifyEmailNotification::class, ResetPasswordNotification::class] as $class) {
            $this->assertContains(ShouldQueue::class, class_implements($class), "{$class} harus ShouldQueue.");
            $this->assertContains(\Illuminate\Bus\Queueable::class, class_uses($class), "{$class} harus memakai Queueable.");
        }
    }
}