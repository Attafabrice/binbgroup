@if (config('services.recaptcha.site_key'))
    <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}" style="margin:1rem 0"></div>
    @error('g-recaptcha-response') <div class="error">{{ $message }}</div> @enderror
    @once
        <script src="https://www.google.com/recaptcha/api.js?hl=fr" async defer></script>
    @endonce
@endif