import { register, registerWithQuery } from "@/functions/register";

import { VideoUpload, VideosList, UserVideos, Player } from "./Videos";
import { InteractionList, Interaction } from "./Interactions";
import { SearchBar, SearchModel } from "./Search";
import { NotificationsList } from "./Notifications/NotificationsList";
import { HistoryList } from "./History/HistoryList";
import { Save, Playlist } from "./Playlists";

import { CommentsList } from "./Comments/CommentsList";
import { UserReplies } from "./Comments/UserReplies";

import ImageUpload from "./Images/ImageUpload";
import ImageLoaded from "./Images/ImageLoaded";

import { Thumbnails } from "./Videos/Thumbnails";
import { SubtitlesList } from "./Subtitles";

import { Subscribe, Report } from "./Actions";
import {
    VideoAutoplaySwitcher,
    ThemeSwitcher,
    AutoplayNextVideoSwitcher,
} from "./Switchs";
import { DynamicInput } from "./Commons";

registerWithQuery(Subscribe, "subscribe-button", {
    isSubscribed: "boolean",
    user: "number",
    size: "string",
});
registerWithQuery(CommentsList, "comments-area", {
    video: "string",
    defaultSort: "string",
});
registerWithQuery(SearchBar, "search-bar", { responsive: "boolean" });
registerWithQuery(UserReplies, "user-replies", {
    comment: "number",
    video: "string",
});
registerWithQuery(Playlist, "playlist-videos", { uuid: "string" });
registerWithQuery(NotificationsList, "site-notifications", { count: "number" });
registerWithQuery(VideosList, "videos-area", { url: "string" });
registerWithQuery(InteractionList, "interactions-area", { target: "number" });
registerWithQuery(Save, "save-video", { video: "number" });
registerWithQuery(Thumbnails, "thumbnails-select", { video: "string" });
registerWithQuery(SubtitlesList, "subtitles-table", { video: "string" });
registerWithQuery(HistoryList, "user-history");
registerWithQuery(Player, "video-player", {
    video_uuid: "string",
    next_video: "string",
});
registerWithQuery(UserVideos, "user-videos", { user: "number" });

registerWithQuery(Report, "report-button", {
    buttonClass: "string",
    reportedClass: "string",
    type: "string",
    id: "number",
});
registerWithQuery(DynamicInput, "dynamic-input", {
    value: "string",
    name: "string",
    url: "string",
});

registerWithQuery(SearchModel, "search-model", {
    endpoint: "string",
    name: "string",
    label: "string",
    value: "string",
});

registerWithQuery(Interaction, "interaction-buttons", {
    model: "string",
    target: "number",
    likes: "number",
    dislikes: "number",
    liked: "boolean",
    disliked: "boolean",
    showCount: "boolean",
});

register(AutoplayNextVideoSwitcher, "autoplay-switch");
register(VideoAutoplaySwitcher, "video-autoplay-switch");
register(ThemeSwitcher, "theme-switch", { id: "string" });
register(VideoUpload, "video-upload", {
    endpoint: "string",
    maxsize: "number",
});
register(ImageUpload, "image-upload", {
    name: "string",
    config: "string",
    class: "string",
});
register(ImageLoaded, "image-loaded", {
    source: "string",
    title: "string",
    hover: "boolean",
    class: "string",
});
