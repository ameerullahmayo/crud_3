<?php

namespace App\Jobs;

use App\Models\Video;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Bus\Dispatchable;

class ProcessVideoDownload implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $videoId;

    public function __construct($videoId){
        $this->videoId = $videoId;
    }

    public function handle()
    {
        $video = Video::find($this->videoId);
        if(!$video) return;

        $links = [];

        switch($video->platform){
            case 'YouTube':
                $links = $this->fetchYouTube($video->video_url);
                break;
            case 'TikTok':
                $links = $this->fetchTikTok($video->video_url);
                break;
            case 'Instagram':
                $links = $this->fetchInstagram($video->video_url);
                break;
            case 'Facebook':
                $links = $this->fetchFacebook($video->video_url);
                break;
            case 'X':
                $links = $this->fetchX($video->video_url);
                break;
            default:
                $video->status='failed';
                $video->save();
                return;
        }

        $video->download_links = $links;
        $video->status='ready';
        $video->processed_at = now();
        $video->save();
    }

    private function fetchYouTube($url){
        $outputDir = storage_path('app/public/videos');
        if(!file_exists($outputDir)) mkdir($outputDir,0755,true);

        $fileName = 'yt_'.time();
        $mp4Path = "$outputDir/{$fileName}.mp4";
        $mp3Path = "$outputDir/{$fileName}.mp3";

        exec("yt-dlp -f 'bestvideo[height<=720]+bestaudio/best[height<=720]' -o '$mp4Path' $url");
        exec("yt-dlp -x --audio-format mp3 -o '$mp3Path' $url");

        return [
            'mp4_720'=>asset("storage/videos/{$fileName}.mp4"),
            'mp3'=>asset("storage/videos/{$fileName}.mp3")
        ];
    }

    private function fetchTikTok($url){
        preg_match('/video\/(\d+)/',$url,$matches);
        if(!isset($matches[1])) return [];
        $videoId=$matches[1];
        $json=file_get_contents("https://www.tiktok.com/node/video/feed?video_id={$videoId}");
        $data=json_decode($json,true);
        $videoUrl=$data['itemInfo']['itemStruct']['video']['downloadAddr'] ?? null;
        return $videoUrl?['mp4_hd'=>$videoUrl]:[];
    }

    private function fetchInstagram($url){
        $jsonUrl=$url.'?_a=1&_d=dis';
        $json=file_get_contents($jsonUrl);
        $data=json_decode($json,true);
        $videoUrl=$data['graphql']['shortcode_media']['video_url'] ?? null;
        return $videoUrl?['mp4_hd'=>$videoUrl]:[];
    }

    private function fetchFacebook($url){
        // FB scraper placeholder
        return ['mp4_hd'=>$url.'?fb_video=true'];
    }

    private function fetchX($url){
        return ['mp4_hd'=>$url.'?x_video=true'];
    }
}