<x-app-layout>
    <div class="relative overflow-hidden bg-slate-950 text-white">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(16,185,129,0.22),transparent_35%),radial-gradient(circle_at_bottom_right,_rgba(6,182,212,0.18),transparent_30%)]"></div>
        <div class="absolute inset-0 opacity-30 bg-[linear-gradient(to_right,rgba(255,255,255,0.04)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,255,255,0.04)_1px,transparent_1px)] bg-[size:42px_42px]"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-[1.4fr_0.8fr] gap-8 items-start">
                <div class="space-y-6">
                    <div class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-2 text-sm text-emerald-100 backdrop-blur">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        Public writer profile
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center gap-5">
                        <img
                            src="{{ $user->profile_image ? asset('storage/' . $user->profile_image) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&color=0F172A&background=CCFBF1&size=256' }}"
                            alt="{{ $user->name }}"
                            class="h-28 w-28 rounded-3xl object-cover ring-4 ring-white/10 shadow-2xl"
                        >

                        <div class="space-y-3">
                            <div>
                                <h1 class="text-4xl sm:text-5xl font-black tracking-tight text-white">{{ $user->name }}</h1>
                                <p class="mt-2 max-w-2xl text-base text-slate-300">
                                    {{ $user->bio ?: 'This writer has not added a bio yet.' }}
                                </p>
                            </div>

                            <div class="flex flex-wrap gap-3">
                                <span class="rounded-full border border-white/10 bg-white/8 px-3 py-1 text-sm text-slate-200">
                                    {{ number_format($user->followers_count) }} followers
                                </span>
                                <span class="rounded-full border border-white/10 bg-white/8 px-3 py-1 text-sm text-slate-200">
                                    {{ number_format($user->following_count) }} following
                                </span>
                                <span class="rounded-full border border-white/10 bg-white/8 px-3 py-1 text-sm text-slate-200">
                                    Member since {{ $user->created_at->format('M Y') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="rounded-3xl border border-white/10 bg-white/10 p-6 backdrop-blur-xl shadow-2xl">
                    <div class="grid grid-cols-2 gap-4">
                        <a href="#followers" class="rounded-2xl border border-white/10 bg-slate-900/40 p-4 text-center transition hover:border-emerald-400/50 hover:bg-slate-900/60">
                            <div class="text-3xl font-bold text-emerald-300">{{ number_format($user->followers_count) }}</div>
                            <div class="mt-1 text-sm text-slate-300">Followers</div>
                        </a>

                        <a href="#following" class="rounded-2xl border border-white/10 bg-slate-900/40 p-4 text-center transition hover:border-cyan-400/50 hover:bg-slate-900/60">
                            <div class="text-3xl font-bold text-cyan-300">{{ number_format($user->following_count) }}</div>
                            <div class="mt-1 text-sm text-slate-300">Following</div>
                        </a>
                    </div>

                    <div class="mt-6 rounded-2xl bg-slate-900/60 p-4 text-sm text-slate-300">
                        @auth
                            @if(auth()->id() === $user->id)
                                This is your profile.
                            @elseif($isFollowing)
                                You are following this writer.
                            @else
                                Follow this writer to keep up with their latest posts and updates.
                            @endif
                        @else
                            Sign in to follow this writer and join the community.
                        @endauth
                    </div>

                    <div class="mt-5">
                        @auth
                            @if(auth()->id() !== $user->id)
                                @if($isFollowing)
                                    <form action="{{ route('unfollow', $user->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full rounded-2xl bg-white px-5 py-3 font-semibold text-slate-950 transition hover:bg-emerald-100">
                                            Unfollow
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('follow', $user->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full rounded-2xl bg-emerald-400 px-5 py-3 font-semibold text-slate-950 transition hover:bg-emerald-300">
                                            Follow
                                        </button>
                                    </form>
                                @endif
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="block w-full rounded-2xl bg-emerald-400 px-5 py-3 text-center font-semibold text-slate-950 transition hover:bg-emerald-300">
                                Sign in to follow
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-slate-50 py-14 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid gap-6 md:grid-cols-3">
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="text-sm font-medium uppercase tracking-[0.2em] text-slate-500">Followers</div>
                    <div class="mt-3 text-4xl font-black text-slate-950">{{ number_format($user->followers_count) }}</div>
                    <p class="mt-2 text-sm text-slate-500">People following {{ $user->name }}.</p>
                </div>
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="text-sm font-medium uppercase tracking-[0.2em] text-slate-500">Following</div>
                    <div class="mt-3 text-4xl font-black text-slate-950">{{ number_format($user->following_count) }}</div>
                    <p class="mt-2 text-sm text-slate-500">People this writer follows.</p>
                </div>
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="text-sm font-medium uppercase tracking-[0.2em] text-slate-500">Mutual</div>
                    <div class="mt-3 text-4xl font-black text-slate-950">{{ number_format(count($mutualFollowerIds)) }}</div>
                    <p class="mt-2 text-sm text-slate-500">Users who follow back.</p>
                </div>
            </div>

            <div class="mt-10 grid grid-cols-1 xl:grid-cols-2 gap-8">
                <section id="followers" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h2 class="text-2xl font-black text-slate-950">Followers</h2>
                            <p class="mt-1 text-sm text-slate-500">People who follow {{ $user->name }}.</p>
                        </div>
                        <a href="{{ route('users.followers', $user->id) }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800">View all</a>
                    </div>

                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        @forelse($followers as $follower)
                            <article class="rounded-2xl border border-slate-200 bg-slate-50 p-4 transition hover:border-emerald-300 hover:bg-emerald-50/60">
                                <div class="flex items-start gap-4">
                                    <a href="{{ route('users.show', $follower) }}" class="shrink-0">
                                        <img
                                            src="{{ $follower->profile_image ? asset('storage/' . $follower->profile_image) : 'https://ui-avatars.com/api/?name=' . urlencode($follower->name) . '&color=0F172A&background=CCFBF1&size=128' }}"
                                            alt="{{ $follower->name }}"
                                            class="h-14 w-14 rounded-2xl object-cover"
                                        >
                                    </a>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <a href="{{ route('users.show', $follower) }}" class="font-bold text-slate-950 hover:text-emerald-700">{{ $follower->name }}</a>
                                            @if(in_array($follower->id, $mutualFollowerIds, true))
                                                <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-semibold text-emerald-700">Mutual</span>
                                            @endif
                                        </div>
                                        <p class="mt-1 line-clamp-2 text-sm text-slate-600">
                                            {{ $follower->bio ?: 'No bio available.' }}
                                        </p>
                                        <div class="mt-3 flex items-center gap-3 text-xs text-slate-500">
                                            <span>{{ number_format($follower->followers_count) }} followers</span>
                                            <span>{{ number_format($follower->following_count) }} following</span>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @empty
                            <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center text-slate-500 sm:col-span-2">
                                No followers yet.
                            </div>
                        @endforelse
                    </div>
                </section>

                <section id="following" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h2 class="text-2xl font-black text-slate-950">Following</h2>
                            <p class="mt-1 text-sm text-slate-500">People {{ $user->name }} follows.</p>
                        </div>
                        <a href="{{ route('users.following', $user->id) }}" class="text-sm font-semibold text-cyan-700 hover:text-cyan-800">View all</a>
                    </div>

                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        @forelse($following as $followedUser)
                            <article class="rounded-2xl border border-slate-200 bg-slate-50 p-4 transition hover:border-cyan-300 hover:bg-cyan-50/60">
                                <div class="flex items-start gap-4">
                                    <a href="{{ route('users.show', $followedUser) }}" class="shrink-0">
                                        <img
                                            src="{{ $followedUser->profile_image ? asset('storage/' . $followedUser->profile_image) : 'https://ui-avatars.com/api/?name=' . urlencode($followedUser->name) . '&color=0F172A&background=CCFBF1&size=128' }}"
                                            alt="{{ $followedUser->name }}"
                                            class="h-14 w-14 rounded-2xl object-cover"
                                        >
                                    </a>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <a href="{{ route('users.show', $followedUser) }}" class="font-bold text-slate-950 hover:text-cyan-700">{{ $followedUser->name }}</a>
                                            @if(in_array($followedUser->id, $mutualFollowerIds, true))
                                                <span class="rounded-full bg-cyan-100 px-2 py-0.5 text-xs font-semibold text-cyan-700">Mutual</span>
                                            @endif
                                        </div>
                                        <p class="mt-1 line-clamp-2 text-sm text-slate-600">
                                            {{ $followedUser->bio ?: 'No bio available.' }}
                                        </p>
                                        <div class="mt-3 flex items-center gap-3 text-xs text-slate-500">
                                            <span>{{ number_format($followedUser->followers_count) }} followers</span>
                                            <span>{{ number_format($followedUser->following_count) }} following</span>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @empty
                            <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center text-slate-500 sm:col-span-2">
                                Not following anyone yet.
                            </div>
                        @endforelse
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
