<!-- Footer Partial -->
<footer class="app-footer">
    <div class="left">
        <span>
            <i class="fa-solid fa-shield-halved"></i>
            Designed &amp; Developed by
            <a href="{{ config('app.credit.url') }}" target="_blank" rel="noopener">{{ config('app.credit.name') }}</a>
        </span>
    </div>
    <div class="right">
        &copy; {{ date('Y') }} <span class="brand">{{ config('app.name', 'Admin Panel') }}</span>. All rights reserved.
    </div>
    </footer>