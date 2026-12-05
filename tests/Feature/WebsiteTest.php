<?php

namespace Tests\Feature;

use App\Models\AddressCode;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Post;
use App\Models\State;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WebsiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_loads_successfully(): void
    {
        $level = ob_get_level();
        $response = $this->get('/');
        $this->assertSame($level, ob_get_level(), 'The response left an output buffer open.');
        $response->assertOk();
    }

    public function test_news_article_can_be_viewed(): void
    {
        $post = Post::create([
            'title' => 'National address register reaches one million records',
            'slug' => 'national-address-register-one-million',
            'excerpt' => 'A milestone for the national addressing programme.',
            'body' => '<p>The register has reached one million verified records.</p>',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->get(route('news.show', $post))
            ->assertOk()
            ->assertSee($post->title);
    }

    public function test_address_lookup_returns_matching_records(): void
    {
        AddressCode::create([
            'code' => 'NG-FC-AMAC-4K7Q',
            'state' => 'Federal Capital Territory',
            'lga' => 'Abuja Municipal Area Council',
            'ward' => 'Ward 1',
            'area' => 'Central Business District',
            'street' => 'Constitution Avenue',
        ]);

        $this->get(route('address.lookup', ['q' => 'Constitution']))
            ->assertOk()
            ->assertSee('NG-FC-AMAC-4K7Q')
            ->assertSee('Constitution Avenue');
    }

    public function test_contact_form_stores_a_message(): void
    {
        $response = $this->post(route('contact.store'), [
            'name' => 'Test Visitor',
            'organisation' => 'Test Organisation',
            'email' => 'visitor@example.com',
            'phone' => '+234 800 000 0000',
            'category' => 'Partnership opportunities',
            'subject' => 'Enquiry about street naming',
            'message' => 'Please share guidance on naming a street in our community.',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'visitor@example.com',
            'organisation' => 'Test Organisation',
            'category' => 'Partnership opportunities',
            'subject' => 'Enquiry about street naming',
        ]);
    }

    public function test_newsletter_subscription_is_stored(): void
    {
        $this->post(route('newsletter.store'), ['email' => 'subscriber@example.com'])
            ->assertRedirect();

        $this->assertDatabaseHas('newsletter_subscribers', ['email' => 'subscriber@example.com']);
    }

    public function test_sitemap_and_robots_are_available(): void
    {
        $this->get('/sitemap.xml')->assertOk()->assertSee('<urlset', false);
        $this->get('/robots.txt')->assertOk()->assertSee('Sitemap:');
    }

    public function test_media_urls_do_not_contain_duplicate_slashes(): void
    {
        config(['filesystems.disks.public.url' => 'https://nac.example//storage']);
        Storage::forgetDisk('public');

        $this->assertSame(
            'https://nac.example/storage/pages/example.jpg',
            media_url('pages/example.jpg')
        );
    }

    public function test_admin_can_manage_primary_navigation(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $this->actingAs($admin)->get('/admin/navigation')
            ->assertOk()
            ->assertSee('Primary navigation')
            ->assertSee('Add menu item')
            ->assertSee('Desktop menu item spacing');

        $this->actingAs($admin)->put(route('admin.navigation.spacing'), [
            'nav_item_spacing' => 32,
        ])->assertRedirect(route('admin.navigation.index'));

        $this->assertDatabaseHas('settings', [
            'key' => 'nav_item_spacing',
            'value' => '32',
        ]);

        $this->actingAs($admin)->post(route('admin.navigation.store'), [
            'menu_id' => Menu::where('location', 'primary')->firstOrFail()->id,
            'label' => 'Test navigation link',
            'url' => '/contact',
            'target' => '_self',
            'sort_order' => 99,
            'is_active' => 1,
        ])->assertRedirect(route('admin.navigation.index'));

        $item = MenuItem::where('label', 'Test navigation link')->firstOrFail();

        $this->get('/')
            ->assertOk()
            ->assertSee('Test navigation link');

        $this->actingAs($admin)->put(route('admin.navigation.update', $item), [
            'menu_id' => $item->menu_id,
            'label' => 'Updated navigation link',
            'url' => '/about',
            'target' => '_self',
            'sort_order' => 99,
            'is_active' => 1,
        ])->assertRedirect(route('admin.navigation.index'));

        $this->assertDatabaseHas('menu_items', [
            'id' => $item->id,
            'label' => 'Updated navigation link',
        ]);

        $this->actingAs($admin)->delete(route('admin.navigation.destroy', $item))
            ->assertRedirect(route('admin.navigation.index'));

        $this->assertDatabaseMissing('menu_items', ['id' => $item->id]);
    }

    public function test_council_members_page_is_separate_from_leadership(): void
    {
        TeamMember::create([
            'name' => 'Leader Person',
            'position' => 'Chairman',
            'member_group' => 'leadership',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        TeamMember::create([
            'name' => 'Council Person',
            'position' => 'Council Member',
            'member_group' => 'council',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $this->get(route('council-members.index'))
            ->assertOk()
            ->assertSee('Council Person')
            ->assertDontSee('Leader Person');

        $this->get(route('leadership.index'))
            ->assertOk()
            ->assertSee('Leader Person')
            ->assertDontSee('Council Person');
    }

    public function test_admin_can_upload_a_council_member_photo(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $this->actingAs($admin)->post(route('admin.team.store'), [
            'name' => 'Photo Council Member',
            'position' => 'Council Member',
            'member_group' => 'council',
            'photo' => UploadedFile::fake()->image('council-member.jpg', 2000, 2500),
            'sort_order' => 1,
            'is_active' => 1,
        ])->assertRedirect(route('admin.team.index'));

        $member = TeamMember::where('name', 'Photo Council Member')->firstOrFail();

        $this->assertNotNull($member->photo);
        $this->assertStringEndsWith('.jpg', $member->photo);
        Storage::disk('public')->assertExists($member->photo);

        $dimensions = getimagesize(Storage::disk('public')->path($member->photo));
        $this->assertSame(1000, $dimensions[0]);
        $this->assertSame(1250, $dimensions[1]);

        $this->get(route('council-members.index'))
            ->assertOk()
            ->assertSee('Photo Council Member');
    }

    public function test_admin_can_set_custom_council_member_photo_dimensions(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $this->actingAs($admin)->post(route('admin.team.store'), [
            'name' => 'Custom Size Member',
            'position' => 'Council Member',
            'member_group' => 'council',
            'photo' => UploadedFile::fake()->image('large-member.jpg', 2000, 2500),
            'photo_width' => 640,
            'photo_height' => 800,
            'photo_quality' => 75,
            'photo_crop' => 1,
            'sort_order' => 1,
            'is_active' => 1,
        ])->assertRedirect(route('admin.team.index'));

        $member = TeamMember::where('name', 'Custom Size Member')->firstOrFail();
        $dimensions = getimagesize(Storage::disk('public')->path($member->photo));

        $this->assertSame(640, $dimensions[0]);
        $this->assertSame(800, $dimensions[1]);
    }

    public function test_admin_can_update_council_member_card_size(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $this->actingAs($admin)->put(route('admin.team.card-size'), [
            'council_card_size' => 'compact',
        ])->assertRedirect();

        $this->assertDatabaseHas('settings', [
            'key' => 'council_card_size',
            'value' => 'compact',
        ]);
    }

    public function test_admin_can_hide_header_verification_button(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'settings' => [
                'header_verify_enabled' => '0',
            ],
        ])->assertRedirect(route('admin.settings.edit'));

        $this->assertDatabaseHas('settings', [
            'key' => 'header_verify_enabled',
            'value' => '0',
        ]);
    }

    public function test_admin_can_disable_homepage_sections(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $this->actingAs($admin)->put(route('admin.content.update'), [
            'content' => [
                'home.sections.verification' => '0',
            ],
        ])->assertRedirect(route('admin.content.edit'));

        $this->assertDatabaseHas('settings', [
            'key' => 'content.home.sections.verification',
            'value' => '0',
        ]);
    }

    public function test_admin_area_requires_authentication(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
    }

    public function test_administrator_can_access_the_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $this->actingAs($admin)->get('/admin')->assertOk();
    }

    public function test_admin_content_page_includes_homepage_fields(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $this->actingAs($admin)->get('/admin/content')
            ->assertOk()
            ->assertSee('Site content')
            ->assertSee('Homepage — Hero')
            ->assertSee('content[home.about.heading]', false)
            ->assertSee('home.about.points', false);
    }

    public function test_admin_can_update_homepage_about_copy(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $this->actingAs($admin)->put(route('admin.content.update'), [
            'content' => [
                'home.about.eyebrow' => 'Our framework',
                'home.about.heading' => 'A new homepage heading',
                'home.about.body' => 'Updated homepage introduction.',
                'home.about.points' => "First key point\nSecond key point",
            ],
        ])->assertRedirect(route('admin.content.edit'));

        $this->assertDatabaseHas('settings', [
            'key' => 'content.home.about.heading',
            'value' => 'A new homepage heading',
        ]);
        $this->assertDatabaseHas('settings', [
            'key' => 'content.home.about.points',
            'value' => "First key point\nSecond key point",
        ]);
    }

    public function test_editor_cannot_access_settings_or_user_management(): void
    {
        $editor = User::factory()->create(['role' => 'editor', 'is_active' => true]);

        $this->actingAs($editor)->get('/admin/settings')->assertForbidden();
        $this->actingAs($editor)->get('/admin/users')->assertForbidden();
        $this->actingAs($editor)->get('/admin/posts')->assertOk();
    }

    public function test_inactive_user_cannot_authenticate(): void
    {
        $user = User::factory()->create([
            'email' => 'inactive@nac.gov.ng',
            'password' => bcrypt('Secret@12345'),
            'role' => 'editor',
            'is_active' => false,
        ]);

        $this->post(route('admin.login.store'), [
            'email' => $user->email,
            'password' => 'Secret@12345',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_states_directory_and_profiles_are_available(): void
    {
        $state = State::create([
            'name' => 'Lagos',
            'slug' => 'lagos',
            'code' => 'LA',
            'capital' => 'Ikeja',
            'zone' => 'South West',
            'lgas_total' => 20,
            'lgas_participating' => 18,
            'committee_status' => 'Constituted',
            'implementation_status' => 'Advanced',
            'summary' => 'Lagos State coordinates addressing implementation across its local government areas.',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->get(route('states.index'))->assertOk()->assertSee('Lagos');
        $this->get(route('states.show', $state))->assertOk()->assertSee('Lagos')->assertSee('Ikeja');
    }

    public function test_admin_can_create_and_update_address_records(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $this->actingAs($admin)->get('/admin/address-codes')->assertOk();

        $this->actingAs($admin)->post(route('admin.address-codes.store'), [
            'code' => 'NG-LA-IKE-7N9X',
            'state' => 'Lagos',
            'lga' => 'Ikeja',
            'ward' => 'Allen Ward',
            'area' => 'Allen',
            'street' => 'Allen Avenue',
        ])->assertRedirect(route('admin.address-codes.index'));

        $record = AddressCode::where('code', 'NG-LA-IKE-7N9X')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.address-codes.update', $record), [
            'code' => 'NG-LA-IKE-7N9X',
            'state' => 'Lagos',
            'lga' => 'Ikeja',
            'ward' => 'Allen Ward',
            'area' => 'Allen',
            'street' => 'Allen Avenue North',
        ])->assertRedirect(route('admin.address-codes.index'));

        $this->assertDatabaseHas('address_codes', [
            'code' => 'NG-LA-IKE-7N9X',
            'street' => 'Allen Avenue North',
        ]);
    }
}
