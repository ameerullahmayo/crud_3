<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Video;
use App\Jobs\ProcessVideoDownload;
use Illuminate\Support\Facades\Validator;

class VideoDownloadController extends Controller
{
    public function index() {
        return view('tools.video-downloader');
    }

    public function fetchVideo(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'video_url' => 'required|url'
        ]);

        if($validator->fails()){
            return response()->json(['status'=>'error','message'=>'Invalid video URL'],422);
        }

        $url = $request->video_url;
        $platform = $this->detectPlatform($url);

        if(!$platform){
            return response()->json(['status'=>'error','message'=>'Unsupported platform'],422);
        }

        $video = Video::create([
            'platform'=>$platform,
            'video_url'=>$url,
            'status'=>'pending'
        ]);

        ProcessVideoDownload::dispatch($video->id);

        return response()->json(['status'=>'success','video_id'=>$video->id,'message'=>'Video is being processed']);
    }

    public function checkStatus(Video $video)
    {
        if($video->status=='ready'){
            return response()->json(['status'=>'ready','download_links'=>$video->download_links]);
        } elseif($video->status=='failed'){
            return response()->json(['status'=>'failed','message'=>'Failed to fetch video']);
        } else {
            return response()->json(['status'=>'pending']);
        }
    }

    private function detectPlatform($url)
    {
        if(preg_match('/(youtube\.com|youtu\.be)/',$url)) return 'YouTube';
        if(preg_match('/(tiktok\.com)/',$url)) return 'TikTok';
        if(preg_match('/(instagram\.com)/',$url)) return 'Instagram';
        if(preg_match('/(facebook\.com|fb\.watch)/',$url)) return 'Facebook';
        if(preg_match('/(twitter\.com|x\.com)/',$url)) return 'X';
        return null;
    }
}