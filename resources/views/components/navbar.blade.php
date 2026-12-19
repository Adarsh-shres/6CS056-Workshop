<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex max-w-6xl flex-col gap-3 px-4 py-3 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <a href="{{ url('/') }}" class="self-start text-lg font-bold tracking-tight md:self-auto">Training Institute</a>
        <div class="flex flex-wrap items-center gap-1.5">
            @auth
                <a href="{{ route('students.index') }}"
                   @if(request()->routeIs('students.*')) aria-current="page" @endif
                   class="inline-flex min-h-10 items-center rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white {{ request()->routeIs('students.*') ? 'bg-gray-700 text-white' : 'text-gray-200' }}">Students</a>
                <a href="{{ route('courses.index') }}"
                   @if(request()->routeIs('courses.*')) aria-current="page" @endif
                   class="inline-flex min-h-10 items-center rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white {{ request()->routeIs('courses.*') ? 'bg-gray-700 text-white' : 'text-gray-200' }}">Courses</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="inline-flex min-h-10 items-center rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white cursor-pointer text-gray-200">Logout</button>
                </form>
            @endauth
            @guest
                <a href="{{ route('register') }}"
                   @if(request()->routeIs('register')) aria-current="page" @endif
                   class="inline-flex min-h-10 items-center rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white {{ request()->routeIs('register') ? 'bg-gray-700 text-white' : 'text-gray-200' }}">Register</a>
                <a href="{{ route('login') }}"
                   @if(request()->routeIs('login')) aria-current="page" @endif
                   class="inline-flex min-h-10 items-center rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white {{ request()->routeIs('login') ? 'bg-gray-700 text-white' : 'text-gray-200' }}">Login</a>
            @endguest
        </div>
    </div>
</nav>
