<script src="{{ asset('assets/frontend') }}/js/vendor/modernizr-3.5.0.min.js"></script>
<script src="{{ asset('assets/frontend') }}/js/vendor/jquery-3.6.0.min.js"></script>
<script src="{{ asset('assets/frontend') }}/js/popper.min.js"></script>
<script src="{{ asset('assets/frontend') }}/js/bootstrap.min.js"></script>
<script src="{{ asset('assets/frontend') }}/js/isotope.pkgd.min.js"></script>
<script src="{{ asset('assets/frontend') }}/js/slick.min.js"></script>
<script src="{{ asset('assets/frontend') }}/js/jquery.meanmenu.min.js"></script>
<script src="{{ asset('assets/frontend') }}/js/ajax-form.js"></script>
<script src="{{ asset('assets/frontend') }}/js/wow.min.js"></script>
<script src="{{ asset('assets/frontend') }}/js/jquery.scrollUp.min.js"></script>
<script src="{{ asset('assets/frontend') }}/js/imagesloaded.pkgd.min.js"></script>
<script src="{{ asset('assets/frontend') }}/js/jquery.magnific-popup.min.js"></script>
<script src="{{ asset('assets/frontend') }}/js/waypoints.min.js"></script>
<script src="{{ asset('assets/frontend') }}/js/jquery.counterup.min.js"></script>
<script src="{{ asset('assets/frontend') }}/js/plugins.js"></script>
<script src="{{ asset('assets/frontend') }}/js/swiper-bundle.min.js"></script>
<script src="{{ asset('assets/frontend') }}/js/main.js"></script>
<script src="{{ asset('ijaboCropTool/ijaboCropTool.min.js') }}"></script>

<script>
    $(window).on('load', function () {
        const profileImageInput = $('#profileImageInput');
        if (!profileImageInput.length) return;

        profileImageInput.ijaboCropTool({
            preview: '#profileImagePreview',
            setRatio: 1,
            allowedExtensions: ['jpg', 'jpeg', 'png'],
            buttonsText: ['CROP', 'CANCEL'],
            buttonsColor: ['#5F2DED', '#f2277e', -15],
            processUrl: '{{ route('image.crop') }}',
            withCSRF: ['_token', $('meta[name="csrf-token"]').attr('content')],
            fileName: 'profile_image',
            onSuccess: function (message) {
                const imagePath = $('#profileImagePreview').attr('src');
                $('#headerProfileImage').attr('src', imagePath);
                $(document).trigger('profile-image-updated', [imagePath]);
                if (typeof toastr !== 'undefined') toastr.success(message);
            },
            onError: function (message) {
                if (typeof toastr !== 'undefined') toastr.error(message);
            }
        });
    });
</script>
