@extends('layouts.app')
@section('title','Online Video Downloader – HD & Original')
@section('content')
<div class="row justify-content-center">
<div class="col-lg-8">
<div class="card-tool">
<h1 class="fw-bold mb-2">Online Video Downloader</h1>
<p class="text-muted mb-4">Download HD / Original quality videos from YouTube, TikTok, Instagram, Facebook, X.</p>

<div class="mb-3">
<span class="platform-badge">YouTube</span>
<span class="platform-badge">TikTok</span>
<span class="platform-badge">Instagram</span>
<span class="platform-badge">Facebook</span>
<span class="platform-badge">X</span>
</div>

<form  onsubmit="event.preventDefault();">
<input type="url" name="video_url" class="form-control mb-3" placeholder="Paste video link here..." required>
<div class="d-grid"><button class="btn btn-main btn-lg" id="videoForm">Fetch Video</button></div>
</form>

<div class="result-box" id="resultBox">
<h6 class="fw-bold mb-3">Available Downloads</h6>
<div id="downloadLinks" class="d-grid gap-2"></div>
</div>
</div>

<div class="mt-4 text-muted small">
<h2 class="h5 text-light">Free Online Video Downloader</h2>
<p>Save videos in HD & Original quality from major platforms. No signup required. Mobile-friendly.</p>
</div>
</div>
</div>
@endsection

@push('js')
<script>
$(document).on("click", "#videoForm", function (e) {
   
    alert('sdfs');
    var url=$('input[name="video_url"]').val();
    $('#globalLoader').fadeIn();
    $('#resultBox').slideUp();

    $.post("{{ route('video.fetch') }}", {_token:"{{ csrf_token() }}", video_url:url}, function(res){
        var videoId=res.video_id;

        function checkStatus(){
            $.get(`/video-status/${videoId}`, function(resp){
                if(resp.status=='ready'){
                    $('#globalLoader').fadeOut();
                    $('#downloadLinks').html('');
                    $.each(resp.download_links,function(key,link){
                        var btnClass=key.includes('mp3')?'btn-outline-light':'btn-success';
                        $('#downloadLinks').append(`<a href="${link}" class="btn ${btnClass} w-100 mb-2" download>${key.replace('_',' ').toUpperCase()}</a>`);
                    });
                    $('#resultBox').slideDown();
                } else if(resp.status=='failed'){
                    $('#globalLoader').fadeOut();
                    alert('Failed to fetch video');
                } else {
                    setTimeout(checkStatus,2000);
                }
            });
        }
        checkStatus();
    }).fail(function(xhr){
        $('#globalLoader').fadeOut();
        alert(xhr.responseJSON.message || 'Something went wrong');
    });
});
</script>
@endpush