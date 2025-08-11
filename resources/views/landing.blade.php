@include('layouts.partials.head')

<body class="bg-blue-600">
  <header class="bg-white border-b">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <img src="{{ asset(config('app.favicon')) }}" alt="Logo" class="w-16 h-16">
        <span class="text-xl font-semibold">{{ config('app.name', 'Ravi Katudia') }}</span>
      </div>
      <div class="flex items-center gap-3">
        @auth
          <a href="{{ route('dashboard') }}" class="btn btn-primary">Dashboard</a>
        @else
          <a href="{{ route('unified.login') }}" class="btn btn-primary">Sign in</a>
          <a href="{{ route('register') }}" class="btn btn-outline-primary">Register</a>
        @endauth
      </div>
    </div>
  </header>

  <main>
    <!-- Hero -->
    <section class="relative overflow-hidden text-white">
      <div class="absolute inset-0 -z-10">
        <div class="absolute -top-24 -left-24 h-72 w-72 rounded-full blur-3xl opacity-40 bg-indigo-500"></div>
        <div class="absolute -bottom-24 -right-24 h-72 w-72 rounded-full blur-3xl opacity-40 bg-purple-500"></div>
        <div class="absolute inset-0 bg-gradient-to-br from-indigo-600/95 via-indigo-700/90 to-purple-700/95"></div>
      </div>
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24 grid md:grid-cols-2 gap-10 items-center">
        <div>
          <h1 class="text-3xl md:text-5xl font-extrabold leading-tight mb-6">Smart Billing, Dues and Finance Admin for Your Business</h1>
          <p class="text-lg text-indigo-100 leading-relaxed">Record invoices and payments, manage clients, vendors and employees, track income/expenses and subscriptions, and get automated due reminders with in-app notifications.</p>
          <div class="mt-6 flex flex-wrap gap-3">
            <span class="px-4 py-2 text-sm font-medium rounded-full bg-white/10 ring-1 ring-white/20">GST Ready</span>
            <span class="px-4 py-2 text-sm font-medium rounded-full bg-white/10 ring-1 ring-white/20">Due Reminders</span>
            <span class="px-4 py-2 text-sm font-medium rounded-full bg-white/10 ring-1 ring-white/20">Subscriptions</span>
            <span class="px-4 py-2 text-sm font-medium rounded-full bg-white/10 ring-1 ring-white/20">Notifications</span>
          </div>
          <div class="mt-8 flex flex-wrap gap-3">
            @auth
              <a href="{{ route('dashboard') }}" class="px-5 py-3 rounded-md bg-white text-indigo-700 font-semibold shadow hover:bg-indigo-50">Go to Dashboard</a>
            @else
              <a href="{{ route('unified.login') }}" class="px-5 py-3 rounded-md bg-white text-indigo-700 font-semibold shadow hover:bg-indigo-50">Sign in to Continue</a>
              <a href="{{ route('register') }}" class="px-5 py-3 rounded-md bg-white/10 border border-white/30 text-white font-semibold hover:bg-white/20">Create Account</a>
            @endauth
            <a href="#modules" class="px-5 py-3 rounded-md bg-white/10 border border-white/30 text-white font-semibold hover:bg-white/20">See Modules</a>
          </div>
        </div>
        <div class="bg-white/10 rounded-xl p-6 backdrop-blur border border-white/20">
          <ul class="space-y-3 text-indigo-50">
            <li class="flex items-start gap-2">
              <span class="text-indigo-200 mt-1">•</span>
              <span>GST-aware invoicing and status tracking</span>
            </li>
            <li class="flex items-start gap-2">
              <span class="text-indigo-200 mt-1">•</span>
              <span>Record payments, payment methods and internal transfers</span>
            </li>
            <li class="flex items-start gap-2">
              <span class="text-indigo-200 mt-1">•</span>
              <span>Vendor and employee dues with automatic reminders</span>
            </li>
            <li class="flex items-start gap-2">
              <span class="text-indigo-200 mt-1">•</span>
              <span>Income/Expense categories with summaries</span>
            </li>
            <li class="flex items-start gap-2">
              <span class="text-indigo-200 mt-1">•</span>
              <span>Subscription client payments and collections</span>
            </li>
            <li class="flex items-start gap-2">
              <span class="text-indigo-200 mt-1">•</span>
              <span>Real-time in-app notifications</span>
            </li>
          </ul>
        </div>
      </div>
    </section>

    <!-- Highlights (Why this system) -->
    <section class="py-12 bg-white border-b">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid gap-6 md:grid-cols-3">
        <div class="p-6 rounded-xl border hover:shadow-md transition-shadow">
          <h3 class="font-semibold text-lg text-gray-900 mb-3">Built for Your Operations</h3>
          <p class="text-sm text-gray-700 leading-relaxed">Designed around day-to-day needs: create invoices, record payments, manage dues and subscriptions—all in one place.</p>
        </div>
        <div class="p-6 rounded-xl border hover:shadow-md transition-shadow">
          <h3 class="font-semibold text-lg text-gray-900 mb-3">Accurate and Compliant</h3>
          <p class="text-sm text-gray-700 leading-relaxed">GST fields and clear statuses keep records consistent. Data is validated and protected throughout.</p>
        </div>
        <div class="p-6 rounded-xl border hover:shadow-md transition-shadow">
          <h3 class="font-semibold text-lg text-gray-900 mb-3">Automated Reminders</h3>
          <p class="text-sm text-gray-700 leading-relaxed">Overdue vendor/employee dues and collection reminders are scheduled daily, with instant in-app alerts.</p>
        </div>
      </div>
    </section>

    <!-- Modules -->
    <section id="modules" class="py-16 md:py-20">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-2">Modules Included</h2>
        <p class="text-gray-600 mb-8">Comprehensive tools to manage every aspect of your business finances</p>
        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
          <div class="group p-6 bg-white rounded-xl border transition-all duration-200 hover:shadow-lg hover:border-indigo-200 hover:-translate-y-1">
            <h3 class="font-semibold text-lg text-gray-900 mb-3">Invoices</h3>
            <p class="text-sm text-gray-600 leading-relaxed mb-4">Create, edit and track GST, totals and statuses. PDF-ready.</p>
            <a href="{{ route('admin.invoices.index') }}" class="mt-3 inline-flex items-center gap-1 text-indigo-600">Open invoices <span class="transition group-hover:translate-x-0.5">→</span></a>
          </div>
          <div class="group p-6 bg-white rounded-xl border transition-all duration-200 hover:shadow-lg hover:border-indigo-200 hover:-translate-y-1">
            <h3 class="font-semibold text-lg text-gray-900 mb-3">Payments</h3>
            <p class="text-sm text-gray-600 leading-relaxed mb-4">Record payments, manage methods and internal transfers.</p>
            <a href="{{ route('admin.payments.index') }}" class="mt-3 inline-flex items-center gap-1 text-indigo-600">Open payments <span class="transition group-hover:translate-x-0.5">→</span></a>
          </div>
          <div class="group p-6 bg-white rounded-xl border transition-all duration-200 hover:shadow-lg hover:border-indigo-200 hover:-translate-y-1">
            <h3 class="font-semibold text-lg text-gray-900 mb-3">Accounts</h3>
            <p class="text-sm text-gray-600 leading-relaxed mb-4">Track balances and map transactions to accounts.</p>
            <a href="{{ route('admin.accounts.index') }}" class="mt-3 inline-flex items-center gap-1 text-indigo-600">Open accounts <span class="transition group-hover:translate-x-0.5">→</span></a>
          </div>
          <div class="group p-6 bg-white rounded-xl border transition-all duration-200 hover:shadow-lg hover:border-indigo-200 hover:-translate-y-1">
            <h3 class="font-semibold text-lg text-gray-900 mb-3">Clients</h3>
            <p class="text-sm text-gray-600 leading-relaxed mb-4">Directory, GST status and full billing history.</p>
            <a href="{{ route('admin.users.index') }}" class="mt-3 inline-flex items-center gap-1 text-indigo-600">Open clients <span class="transition group-hover:translate-x-0.5">→</span></a>
          </div>
          <div class="group p-6 bg-white rounded-xl border transition-all duration-200 hover:shadow-lg hover:border-indigo-200 hover:-translate-y-1">
            <h3 class="font-semibold text-lg text-gray-900 mb-3">Vendors</h3>
            <p class="text-sm text-gray-600 leading-relaxed mb-4">Categories, payments and due tracking.</p>
            <a href="{{ route('admin.vendors.index') }}" class="mt-3 inline-flex items-center gap-1 text-indigo-600">Open vendors <span class="transition group-hover:translate-x-0.5">→</span></a>
          </div>
          <div class="group p-6 bg-white rounded-xl border transition-all duration-200 hover:shadow-lg hover:border-indigo-200 hover:-translate-y-1">
            <h3 class="font-semibold text-lg text-gray-900 mb-3">Employees</h3>
            <p class="text-sm text-gray-600 leading-relaxed mb-4">Profiles, categories, salary payments and dues.</p>
            <a href="{{ route('admin.employees.index') }}" class="mt-3 inline-flex items-center gap-1 text-indigo-600">Open employees <span class="transition group-hover:translate-x-0.5">→</span></a>
          </div>
          <div class="group p-6 bg-white rounded-xl border transition-all duration-200 hover:shadow-lg hover:border-indigo-200 hover:-translate-y-1">
            <h3 class="font-semibold text-lg text-gray-900 mb-3">Income & Expenses</h3>
            <p class="text-sm text-gray-600 leading-relaxed mb-4">Categorized transactions and summaries.</p>
            <a href="{{ route('admin.income.index') }}" class="mt-3 inline-flex items-center gap-1 text-indigo-600">Open income <span class="transition group-hover:translate-x-0.5">→</span></a>
          </div>
          <div class="group p-6 bg-white rounded-xl border transition-all duration-200 hover:shadow-lg hover:border-indigo-200 hover:-translate-y-1">
            <h3 class="font-semibold text-lg text-gray-900 mb-3">Subscriptions</h3>
            <p class="text-sm text-gray-600 leading-relaxed mb-4">Manage subscription clients and their payments.</p>
            <a href="{{ route('admin.subscription-clients.index') }}" class="mt-3 inline-flex items-center gap-1 text-indigo-600">Open subscriptions <span class="transition group-hover:translate-x-0.5">→</span></a>
          </div>
          <div class="group p-6 bg-white rounded-xl border transition-all duration-200 hover:shadow-lg hover:border-indigo-200 hover:-translate-y-1">
            <h3 class="font-semibold text-lg text-gray-900 mb-3">Due Reminders</h3>
            <p class="text-sm text-gray-600 leading-relaxed mb-4">Automatic daily reminders for overdue vendor/employee dues.</p>
            <a href="{{ route('admin.due-reminders.index') }}" class="mt-3 inline-flex items-center gap-1 text-indigo-600">View reminders <span class="transition group-hover:translate-x-0.5">→</span></a>
          </div>
          <div class="group p-6 bg-white rounded-xl border transition-all duration-200 hover:shadow-lg hover:border-indigo-200 hover:-translate-y-1">
            <h3 class="font-semibold text-lg text-gray-900 mb-3">Notifications</h3>
            <p class="text-sm text-gray-600 leading-relaxed mb-4">In-app notifications for payments and reminders.</p>
            <a href="{{ route('admin.notifications.index') }}" class="mt-3 inline-flex items-center gap-1 text-indigo-600">View notifications <span class="transition group-hover:translate-x-0.5">→</span></a>
          </div>
        </div>
      </div>
    </section>

    <!-- How it works -->
    <section class="py-16 bg-white border-t">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid md:grid-cols-2 gap-10 items-start">
        <div class="p-6 rounded-xl border hover:shadow-md transition-shadow">
          <h3 class="text-xl font-bold text-gray-900 mb-4">Simple Workflow</h3>
          <ol class="text-sm text-gray-700 space-y-3 list-decimal pl-5 leading-relaxed">
            <li>Create invoice and assign client/vendor</li>
            <li>Record payment against invoice or due</li>
            <li>Track remaining amounts and histories</li>
            <li>Review summaries for income and expenses</li>
          </ol>
        </div>
        <div class="p-6 rounded-xl border hover:shadow-md transition-shadow">
          <h3 class="text-xl font-bold text-gray-900 mb-4">Automation & Alerts</h3>
          <ul class="text-sm text-gray-700 space-y-3 list-disc pl-5 leading-relaxed">
            <li>Daily scheduler at 09:00 finds dues older than 15 days</li>
            <li>Creates notifications so you can act promptly</li>
            <li>Mark notifications as read and track counts in header</li>
          </ul>
          <p class="mt-4 text-xs text-gray-500 italic">Note: Online payment gateway is not enabled; payments are recorded within the system.</p>
        </div>
      </div>
    </section>

    <!-- Testimonials -->
    <section class="py-16 bg-gray-50 border-t">
      <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 grid md:grid-cols-3 gap-6">
        <figure class="p-6 bg-white rounded-xl border hover:shadow-md transition-shadow">
          <blockquote class="text-sm text-gray-700 leading-relaxed italic">"Clean and straightforward. Creating invoices and tracking dues is quick, and the reminders keep our team on time."</blockquote>
          <figcaption class="mt-4 text-xs text-gray-500 font-medium">Operations Lead, Services Firm</figcaption>
        </figure>
        <figure class="p-6 bg-white rounded-xl border hover:shadow-md transition-shadow">
          <blockquote class="text-sm text-gray-700 leading-relaxed italic">"Exactly what we needed to centralize payments and vendor records without extra complexity."</blockquote>
          <figcaption class="mt-4 text-xs text-gray-500 font-medium">Finance Manager</figcaption>
        </figure>
        <figure class="p-6 bg-white rounded-xl border hover:shadow-md transition-shadow">
          <blockquote class="text-sm text-gray-700 leading-relaxed italic">"Notifications and daily schedules help us stay on top of what matters."</blockquote>
          <figcaption class="mt-4 text-xs text-gray-500 font-medium">Admin Coordinator</figcaption>
        </figure>
      </div>
    </section>

    <!-- FAQ -->
    <section class="py-16 bg-white border-t">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h3 class="text-2xl font-bold text-gray-900 mb-2">Frequently Asked Questions</h3>
        <p class="text-gray-600 mb-6">Common questions about our system and how it works</p>
        <div class="mt-6 space-y-3">
          <details class="group rounded-lg border p-4 bg-white hover:shadow-sm transition-shadow">
            <summary class="flex cursor-pointer list-none items-center justify-between">
              <span class="font-medium text-gray-900">Does it support online payments?</span>
              <span class="text-gray-400 group-open:rotate-180 transition-transform duration-200">⌄</span>
            </summary>
            <p class="mt-3 text-sm text-gray-700 leading-relaxed">Online payment gateway is not enabled. You can record payments received and keep complete histories.</p>
          </details>
          <details class="group rounded-lg border p-4 bg-white hover:shadow-sm transition-shadow">
            <summary class="flex cursor-pointer list-none items-center justify-between">
              <span class="font-medium text-gray-900">How are reminders sent?</span>
              <span class="text-gray-400 group-open:rotate-180 transition-transform duration-200">⌄</span>
            </summary>
            <p class="mt-3 text-sm text-gray-700 leading-relaxed">A daily scheduler checks for dues older than 15 days and creates in-app notifications for quick action.</p>
          </details>
          <details class="group rounded-lg border p-4 bg-white hover:shadow-sm transition-shadow">
            <summary class="flex cursor-pointer list-none items-center justify-between">
              <span class="font-medium text-gray-900">Is data secure?</span>
              <span class="text-gray-400 group-open:rotate-180 transition-transform duration-200">⌄</span>
            </summary>
            <p class="mt-3 text-sm text-gray-700 leading-relaxed">Yes. Authentication uses Laravel Fortify with OTP, and standard protections (CSRF, XSS, SQLi) are applied throughout.</p>
          </details>
        </div>
      </div>
    </section>

    <!-- Security & Tech -->
    <section class="py-16">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid md:grid-cols-2 gap-10">
        <div>
          <h3 class="text-xl font-bold text-gray-900 mb-4">Security</h3>
          <ul class="text-sm text-gray-700 list-disc pl-5 space-y-2 leading-relaxed">
            <li>Authentication with Laravel Fortify + OTP</li>
            <li>Role-based access, CSRF/XSS/SQLi protections</li>
            <li>Hashed passwords and session security</li>
          </ul>
        </div>
        <div>
          <h3 class="text-xl font-bold text-gray-900 mb-4">Support</h3>
          <p class="text-sm text-gray-700 leading-relaxed">Need changes or have questions? Reach out via the form below. We tailor the system to your process.</p>
        </div>
      </div>
    </section>

    <!-- Contact Us -->
    <section id="contact" class="py-16 bg-white border-t">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-2">Contact Us</h2>
        <p class="text-gray-600 mb-6">Get in touch for customizations, support, or questions</p>
        @if (session('success'))
          <div class="mb-4 p-4 rounded bg-green-50 text-green-700">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
          <div class="mb-4 p-4 rounded bg-red-50 text-red-700">
            <ul class="list-disc pl-5">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif
        <form action="{{ route('contact.store') }}" method="POST" class="grid gap-4 sm:grid-cols-2">
          @csrf
          <div class="sm:col-span-1">
            <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded border px-3 py-2" />
          </div>
          <div class="sm:col-span-1">
            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded border px-3 py-2" />
          </div>
          <div class="sm:col-span-1">
            <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
            <input type="text" name="phone" value="{{ old('phone') }}" class="w-full rounded border px-3 py-2" />
          </div>
          <div class="sm:col-span-1">
            <label class="block text-sm font-medium text-gray-700 mb-1">Subject</label>
            <input type="text" name="subject" value="{{ old('subject') }}" class="w-full rounded border px-3 py-2" />
          </div>
          <div class="sm:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Message</label>
            <textarea name="message" rows="5" required class="w-full rounded border px-3 py-2">{{ old('message') }}</textarea>
          </div>
          <div class="sm:col-span-2">
            <button type="submit" class="px-5 py-3 rounded-md bg-indigo-600 text-white font-semibold hover:bg-indigo-700">Send message</button>
          </div>
        </form>
      </div>
    </section>

    <!-- CTA -->
    <section class="py-16 bg-gray-50">
      <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h3 class="text-2xl font-bold text-gray-900">Ready to Get Started?</h3>
        <p class="mt-3 text-gray-600 leading-relaxed">Sign in to your account or create a new one to explore the dashboard.</p>
        <div class="mt-6 flex justify-center gap-3">
          <a href="{{ route('unified.login') }}" class="px-5 py-3 rounded-md bg-indigo-600 text-white font-semibold hover:bg-indigo-700">Sign in</a>
          <a href="{{ route('register') }}" class="px-5 py-3 rounded-md border font-semibold text-indigo-600 border-indigo-200 hover:bg-indigo-50">Register</a>
        </div>
      </div>
    </section>
  </main>

  <footer class="py-10 border-t bg-gray-150">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-sm text-gray-500">
      <p class="mb-1">&copy; {{ date('Y') }} {{ config('app.name', 'Ravi Katudia') }}. All rights reserved.</p>
      <p>Designed &amp; Developed by 
        <a href="{{ config('app.credit.url') }}" class="text-indigo-600" target="_blank" rel="noopener">
          {{ config('app.credit.name') }}
        </a>
      </p>
    </div>
  </footer>
</body>


