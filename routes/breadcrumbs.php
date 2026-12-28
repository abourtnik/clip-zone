<?php

use App\Models\Playlist;
use App\Models\Video;
use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Generator as BreadcrumbTrail;

// VIDEOS

Breadcrumbs::for('videos', function (BreadcrumbTrail $trail) {
    $trail->push(__('Videos'), route('profile.videos.index'));
});

Breadcrumbs::for('create_video', function (BreadcrumbTrail $trail, Video $video) {
    $trail->parent('videos');
    $trail->push($video->title, route('profile.videos.create', $video));
});

Breadcrumbs::for('edit_video', function (BreadcrumbTrail $trail, Video $video) {
    $trail->parent('videos');
    $trail->push($video->title, route('profile.videos.edit', $video));
});

Breadcrumbs::for('show_video', function (BreadcrumbTrail $trail, Video $video) {
    $trail->parent('videos');
    $trail->push($video->title, route('profile.videos.edit', $video));
});

// PLAYLISTS

// Index
Breadcrumbs::for('playlists', function (BreadcrumbTrail $trail) {
    $trail->push(__('Playlists'), route('profile.playlists.index'));
});

// Playlists > Create Playlist
Breadcrumbs::for('create_playlist', function (BreadcrumbTrail $trail) {
    $trail->parent('playlists');
    $trail->push(__('Create new playlist'), route('profile.playlists.create'));
});

// Playlists > Update Playlist [Playlist]
Breadcrumbs::for('edit_playlist', function (BreadcrumbTrail $trail, Playlist $playlist) {
    $trail->parent('playlists');
    $trail->push($playlist->title, route('profile.playlists.edit', $playlist));
});

// CATEGORIES

Breadcrumbs::for('categories', function (BreadcrumbTrail $trail) {
    $trail->push(__('Categories'), route('admin.categories.index'));
});
