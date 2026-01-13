<div id="BottomNav" class="relative flex w-full h-[138px] shrink-0">
    <nav class="fixed bottom-5 w-full max-w-[640px] px-5 z-10">
        <div class="grid grid-cols-4 h-fit rounded-[40px] justify-between py-4 px-5 bg-ngekos-black">

            {{-- HOME --}}
            <a href="{{ route('home') }}"
               class="flex flex-col items-center text-center gap-0">
                <i class="bi bi-house-door-fill text-[32px] leading-none inline-flex {{ request()->routeIs('home') ? 'text-emerald-200' : 'text-white' }}"></i>
                <span class="font-semibold text-sm {{ request()->routeIs('home') ? 'text-emerald-200' : 'text-white' }}">Home</span>
            </a>

            {{-- ORDERS --}}
            <a href="{{ route('order.index') }}" class="flex flex-col items-center text-center gap-0 ">
                <i class="bi bi-bag-plus-fill text-[32px] leading-none inline-flex {{ request()->routeIs('order.*') ? 'text-emerald-200' : 'text-white' }}"></i>
                <span class="font-semibold text-sm {{ request()->routeIs('order.*') ? 'text-emerald-200' : 'text-white' }}">Orders</span>
            </a>

            {{-- FIND --}}
            <a href="{{ route('find.index') }}" class="flex flex-col items-center text-center gap-0">
                <i class="bi bi-card-list text-[32px] leading-none inline-flex {{ request()->routeIs('find.*') ? 'text-emerald-200' : 'text-white' }}"></i>
                <span class="font-semibold text-sm {{ request()->routeIs('find.*') ? 'text-emerald-200' : 'text-white' }}">Find</span>
            </a>

            {{-- PROFILE --}}
            <a href="{{ route('profile.index') }}" class="flex flex-col items-center text-center gap-0">
                <i class="bi bi-person-circle text-[32px] leading-none inline-flex {{ request()->routeIs('profile.*') ? 'text-emerald-200' : 'text-white' }}"></i>
                <span class="font-semibold text-sm {{ request()->routeIs('profile.*') ? 'text-emerald-200' : 'text-white' }}">Profile</span>
            </a>

        </div>
    </nav>
</div>
