<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Gallery\Tests\Feature;

use Atrium\Admin\Auth\Permissions;
use Atrium\Gallery\Tests\TestCase;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Mockery;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Video files uploaded for an album.
 */
final class VideoUploadTest extends TestCase
{
    /** The head of an MP4 and of a WebM file, enough to tell what they are. */
    private const MP4 = "\x00\x00\x00\x18ftypmp42\x00\x00\x00\x00mp42isom";

    private const WEBM = "\x1a\x45\xdf\xa3\x9f\x42\x86\x81\x01\x42\xf7\x81\x01\x42\xf2\x81\x04\x42\xf3\x81\x08\x42\x82\x84webm\x42\x87\x81\x04\x42\x85\x81\x02";

    private function file(string $name, string $content = self::MP4): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, $content);
    }

    /**
     * @return array<string,array{string,string,string}>
     */
    public static function videos(): array
    {
        return [
            'mp4' => ['film.mp4', self::MP4, 'mp4'],
            'webm' => ['film.webm', self::WEBM, 'webm'],
            'capitals' => ['FILM.MP4', self::MP4, 'mp4'],
        ];
    }

    #[DataProvider('videos')]
    public function test_a_video_is_stored_by_month_under_a_name_of_its_own(string $name, string $content, string $extension): void
    {
        Carbon::setTestNow('2026-03-05 12:00:00');

        $response = $this->actingAs($this->admin(), 'admin')
            ->postJson('/admin/gallery/video', ['file' => $this->file($name, $content)])
            ->assertOk()
            ->assertJsonPath('filename', $name);

        $path = (string) $response->json('path');
        $this->assertMatchesRegularExpression('#^/storage/gallery/videos/2026/03/[0-9a-f-]{36}\.'.$extension.'$#', $path);
        $this->assertSame($content, Storage::disk('public')->get(substr($path, strlen('/storage/'))));
    }

    public function test_the_upload_disk_of_the_site_is_used(): void
    {
        config()->set('atrium.uploads.disk', 'cloud');
        Storage::fake('cloud');
        config()->set('filesystems.disks.cloud.driver', 'local');

        $this->actingAs($this->admin(), 'admin')
            ->postJson('/admin/gallery/video', ['file' => $this->file('film.mp4')])
            ->assertOk();

        $this->assertCount(1, Storage::disk('cloud')->allFiles('gallery/videos'));
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    /**
     * @return array<string,array{string,string,string}>
     */
    public static function refused(): array
    {
        return [
            'another kind' => ['film.mov', self::MP4, 'type_not_allowed'],
            'a page' => ['film.html', '<html><script>alert(1)</script></html>', 'type_not_allowed'],
            'a script' => ['film.php', '<?php echo 1;', 'type_not_allowed'],
            'a double ending' => ['film.mp4.php', self::MP4, 'type_not_allowed'],
            'no ending' => ['film', self::MP4, 'type_not_allowed'],
            'a page named mp4' => ['film.mp4', '<html><script>alert(1)</script></html>', 'content_mismatch'],
            'a webm named mp4' => ['film.mp4', self::WEBM, 'content_mismatch'],
            'an mp4 named webm' => ['film.webm', self::MP4, 'content_mismatch'],
        ];
    }

    #[DataProvider('refused')]
    public function test_anything_else_is_refused_and_not_stored(string $name, string $content, string $reason): void
    {
        $this->actingAs($this->admin(), 'admin')
            ->postJson('/admin/gallery/video', ['file' => $this->file($name, $content)])
            ->assertUnprocessable()
            ->assertExactJson(['message' => $reason === 'type_not_allowed'
                ? __('atrium::files.errors.type_not_allowed', ['types' => 'mp4, webm'])
                : __('atrium::files.errors.content_mismatch', ['type' => pathinfo($name, PATHINFO_EXTENSION)])]);

        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_a_request_without_a_file_is_refused(): void
    {
        $this->actingAs($this->admin(), 'admin')
            ->postJson('/admin/gallery/video')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['file' => __('atrium::files.errors.required')]);

        $this->postJson('/admin/gallery/video', ['file' => 'film.mp4'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['file' => __('atrium::files.errors.upload_broken')]);
    }

    /**
     * @return array<string,array{int,int}>
     */
    public static function sizes(): array
    {
        return ['exactly the limit' => [1536, 200], 'one kilobyte more' => [1537, 422]];
    }

    #[DataProvider('sizes')]
    public function test_the_size_is_limited_by_the_settings(int $kilobytes, int $status): void
    {
        config()->set('atrium-gallery.video_max_size', 1536);

        $response = $this->actingAs($this->admin(), 'admin')
            ->postJson('/admin/gallery/video', ['file' => $this->file('film.mp4', str_pad(self::MP4, $kilobytes * 1024, "\0"))])
            ->assertStatus($status);

        if ($status === 422) {
            $response->assertJsonValidationErrors(['file' => __('atrium::files.errors.too_big', ['max' => 1.5])]);
        }

        $this->assertCount($status === 200 ? 1 : 0, Storage::disk('public')->allFiles());
    }

    /**
     * @return array<string,array{int,string}>
     */
    public static function limits(): array
    {
        // kilobytes, the megabytes the message names
        return ['rounded down' => [2099, '2'], 'rounded up' => [2100, '2.1']];
    }

    #[DataProvider('limits')]
    public function test_the_limit_in_the_message_is_rounded_to_a_tenth_of_a_megabyte(int $limit, string $megabytes): void
    {
        config()->set('atrium-gallery.video_max_size', $limit);

        $this->actingAs($this->admin(), 'admin')
            ->postJson('/admin/gallery/video', ['file' => UploadedFile::fake()->create('film.mp4', $limit + 1)])
            ->assertJsonValidationErrors(['file' => __('atrium::files.errors.too_big', ['max' => $megabytes])]);
    }

    public function test_a_disk_that_cannot_write_says_so_instead_of_giving_an_address(): void
    {
        $disk = Mockery::mock(Filesystem::class);
        $disk->shouldReceive('putFileAs')->once()->andReturnFalse();
        Storage::set('public', $disk);

        $this->actingAs($this->admin(), 'admin')
            ->postJson('/admin/gallery/video', ['file' => $this->file('film.mp4')])
            ->assertInternalServerError()
            ->assertJsonPath('message', __('atrium::files.errors.upload_broken'))
            ->assertJsonMissingPath('path');
    }

    /**
     * @return array<string,array{array<int,string>,int}>
     */
    public static function permissions(): array
    {
        return [
            'may create albums' => [['gallery_albums.view', 'gallery_albums.create'], 200],
            'may change albums' => [['gallery_albums.view', 'gallery_albums.update'], 200],
            'only creates' => [['gallery_albums.create'], 200],
            'only changes' => [['gallery_albums.update'], 200],
            'only looks' => [['gallery_albums.view'], 403],
            'only deletes' => [['gallery_albums.delete'], 403],
            'nothing' => [[], 403],
        ];
    }

    /**
     * @param  array<int,string>  $permissions
     */
    #[DataProvider('permissions')]
    public function test_only_who_may_write_albums_uploads(array $permissions, int $status): void
    {
        $this->actingAs($this->editor($permissions), 'admin')
            ->postJson('/admin/gallery/video', ['file' => $this->file('film.mp4')])
            ->assertStatus($status);

        $this->assertCount($status === 200 ? 1 : 0, Storage::disk('public')->allFiles());
    }

    public function test_every_other_permission_is_not_enough(): void
    {
        $others = array_values(array_diff(app(Permissions::class)->all(), ['gallery_albums.create', 'gallery_albums.update']));

        $this->actingAs($this->editor($others), 'admin')
            ->postJson('/admin/gallery/video', ['file' => $this->file('film.mp4')])
            ->assertForbidden();
    }

    public function test_a_guest_cannot_upload(): void
    {
        $this->postJson('/admin/gallery/video', ['file' => $this->file('film.mp4')])->assertUnauthorized();

        $this->assertSame([], Storage::disk('public')->allFiles());
    }
}
