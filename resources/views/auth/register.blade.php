@extends('layouts.app')

@section('title', 'Create Account · Sakanak')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="max-w-md mx-auto bg-white rounded-2xl border border-sky-200 shadow-sm overflow-hidden">
        <div class="bg-sky-400 text-white px-5 py-3.5 flex items-center justify-between">
            <span class="font-bold text-sm">Create Account</span>
            <span class="text-xs font-semibold bg-white/25 px-2.5 py-0.5 rounded-full">Sakanak</span>
        </div>

        <form method="POST" action="{{ route('register.store') }}" class="p-6 space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">Full Name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-sky-300 bg-sky-50/40 text-sm focus:outline-none focus:ring-2 focus:ring-sky-400" />
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Email Address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-sky-300 bg-sky-50/40 text-sm focus:outline-none focus:ring-2 focus:ring-sky-400" />
            </div>

            <div>
                <label for="phone" class="block text-sm font-semibold text-slate-700 mb-1.5">Phone Number</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone') }}"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-sky-300 bg-sky-50/40 text-sm focus:outline-none focus:ring-2 focus:ring-sky-400" />
            </div>

            <div>
                <label for="role" class="block text-sm font-semibold text-slate-700 mb-1.5">Account Type</label>
                <select id="role" name="role" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-sky-300 bg-sky-50/40 text-sm focus:outline-none focus:ring-2 focus:ring-sky-400">
                    <option value="student" @selected(old('role') === 'student')>Student</option>
                    <option value="owner" @selected(old('role') === 'owner')>Apartment Owner</option>
                </select>
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">Password</label>
                <input id="password" name="password" type="password" required autocomplete="new-password"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-sky-300 bg-sky-50/40 text-sm focus:outline-none focus:ring-2 focus:ring-sky-400" />
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1.5">Confirm Password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-sky-300 bg-sky-50/40 text-sm focus:outline-none focus:ring-2 focus:ring-sky-400" />
            </div>

            <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-sky-400 hover:bg-sky-500 text-white font-bold text-sm transition cursor-pointer">
                Create Account
            </button>

            <div class="text-center pt-1">
                <a href="{{ route('login') }}" class="text-xs font-bold text-sky-700 hover:underline">Back to Login</a>
            </div>
        </form>
    </div>
</section>
@endsection
