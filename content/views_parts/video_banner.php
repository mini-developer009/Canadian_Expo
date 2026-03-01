
<?php
    if(count($this->data["video_banner"]) > 0){
        $js_array_str = "[";
        $condition_added = false;
        foreach ($this->data["video_banner"] as $video_id) {
            if($condition_added){ $js_array_str .= ", "; }
            $js_array_str .= "'". $video_id ."'";
            $condition_added = true;
        }
        $js_array_str .= "]";
?>

    <div class="video-banner-section" style="overflow: hidden; position: relative; width: 100%; margin-top: 70px; margin: auto">
        <style>
            /* Make the youtube video responsive */
            .iframe-container{
                position: relative;
                width: 100%;
                padding-bottom: 50.2%;
                height: 0;
            }
            .iframe-container iframe{
                position: absolute;
                top:0;
                left: 0;
                width: 100%;
                height: 100%;
            }
        </style>

        <div class="iframe-container">
            <div id="player"></div>
        </div>

        <script>
            const youtubeVideoIds = <?php echo $js_array_str; ?>;
            var videoIdIndex = 0;

            var tag = document.createElement('script');
            tag.src = "https://www.youtube.com/iframe_api";
            var firstScriptTag = document.getElementsByTagName('script')[0];
            firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);

            //after the API code downloads.
            var player;
            function onYouTubeIframeAPIReady() {
                player = new YT.Player('player', {
                    width: '100%',
                    videoId: youtubeVideoIds[0],
                    playerVars: {'autoplay': 1, 'playsinline': 1, 'controls': 0, 'showinfo': 0, 'rel': 0, 'autoplay': 1, 'loop': 1, 'mute': 1},
                    events: {
                        'onReady': onPlayerReady,
                        'onStateChange': onPlayerStateChange
                    }
                });
            }

            function onPlayerReady(event) {
                event.target.mute();
                //event.target.playVideo();
                player.setLoop(true);
            }

            function onPlayerStateChange(event) {
                if(event.data == YT.PlayerState.ENDED){
                    videoIdIndex++;
                    if(videoIdIndex >= youtubeVideoIds.length){videoIdIndex = 0;}
                    player.loadVideoById(youtubeVideoIds[videoIdIndex]);

                    event.target.playVideo();
                }
            }

            function startClock(){
                player.playVideo();
            }
            if(window.addEventListener) {
                window.addEventListener('load',startClock,false);
            } else {
                window.attachEvent('onload',startClock);
            }
        </script>
    </div>
<?php
    }
?>