<script>
    window.samajUser = @json(auth()->check() ? ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'mobile' => auth()->user()->mobile] : null);
    window.samajMemberPage = @json(url('/member'));
    window.samajLogin = @json(url('/login'));
    window.samajPayConfirm = @json(url('/payments/confirm'));
    window.samajRegisterOtp = @json(url('/register/otp'));
    window.samajLoginOtp = @json(url('/login/otp'));
</script>
