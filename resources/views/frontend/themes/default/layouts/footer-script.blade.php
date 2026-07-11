    <script src="{{ asset('frontend/js/jquery.min.js') }}" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/ScrollMagic/2.0.5/ScrollMagic.min.js" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/ScrollMagic/2.0.5/plugins/animation.gsap.min.js" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/1.20.2/utils/Draggable.min.js" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r83/three.js" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.imagesloaded/4.1.4/imagesloaded.pkgd.js" defer></script>
   
    <script src="{{ asset('frontend/js/clapatwebgl.js') }}" defer></script>
    <script src="{{ asset('frontend/js/hover.js') }}" defer></script>
    <script src="{{ asset('frontend/js/plugins.js') }}" defer></script>
    <script src="{{ asset('frontend/js/scripts.js') }}" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/infiniteslidev2@2.0.1-1/infiniteslidev2.min.js" defer></script>
    <script type="text/javascript">
        window.addEventListener('load', function() {
            if (typeof $ !== 'undefined' && $.fn.infiniteslide) {
                $('.scroll').infiniteslide({
                    speed: 130,
                    direction: 'left'
                });
            }
        });
    </script>

