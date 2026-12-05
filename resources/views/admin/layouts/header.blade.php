<header class="flex min-h-16 items-center gap-3 border-b border-line bg-white px-4 sm:px-8">
    <button type="button" class="btn btn-line lg:hidden" data-sidebar-toggle aria-controls="sidebar" aria-expanded="false">Menu</button>
    <div class="ml-auto text-right">
        <p class="font-semibold text-ink">{{ auth('admin')->user()->name }}</p>
        <p class="text-xs text-mute">{{ auth('admin')->user()->role?->name ?? 'No role assigned' }}</p>
    </div>
    <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="btn btn-line">Log out</button></form>
</header>
