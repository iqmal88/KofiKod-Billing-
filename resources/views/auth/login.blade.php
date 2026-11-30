@extends('layouts.auth')

@section('title', 'Sign in | KofiKod')

@push('styles')
    <style>
        .login-page {
            min-height: 100vh;
            min-height: 100svh;
            display: grid;
            padding: 0;
            background: #fff;
        }
        .login-frame {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            width: 100%;
            min-height: 100vh;
            min-height: 100svh;
            overflow: hidden;
            background: #fff;
            border: 0;
            border-radius: 0;
            box-shadow: none;
        }
        .login-intro {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            padding: 52px 48px 38px;
            color: #fff;
            background: linear-gradient(145deg, #123a6d 0%, #0b2850 100%);
        }
        .login-intro::before, .login-intro::after {
            position: absolute;
            content: "";
            pointer-events: none;
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 50%;
        }
        .login-intro::before { width: 420px; height: 420px; right: -220px; top: -170px; }
        .login-intro::after { width: 300px; height: 300px; right: -150px; top: -110px; }
        .login-brand, .login-copy, .login-footnote { position: relative; z-index: 1; }
        .login-brand {
            display: inline-flex;
            align-items: center;
            width: fit-content;
            padding: 13px 17px;
            background: #fff;
            border-radius: 12px;
        }
        .login-brand img { display: block; width: 218px; max-width: 100%; height: auto; }
        .login-copy { max-width: 440px; margin: 55px 0; }
        .login-eyebrow {
            display: inline-block;
            margin-bottom: 16px;
            color: #b9d2ff;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .16em;
            text-transform: uppercase;
        }
        .login-copy h1 { max-width: 420px; margin: 0 0 16px; color: #fff; font-size: clamp(2rem, 4vw, 2.7rem); font-weight: 650; line-height: 1.12; letter-spacing: -.04em; }
        .login-copy p { max-width: 390px; margin: 0; color: #d2def0; font-size: 1rem; line-height: 1.7; }
        .login-features { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 32px; }
        .login-feature {
            display: flex;
            align-items: center;
            gap: 10px;
            min-height: 48px;
            padding: 10px 12px;
            color: #f4f8ff;
            font-size: .88rem;
            background: rgba(255,255,255,.07);
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 10px;
        }
        .login-feature i { color: #82b1ff; font-size: 1rem; }
        .login-footnote { color: #a9bfdd; font-size: .78rem; }
        .login-form-panel { display: flex; align-items: center; justify-content: center; padding: 52px clamp(28px, 7vw, 112px); }
        .login-form-wrap { width: 100%; max-width: 360px; }
        .login-form-wrap h2 { margin: 0 0 8px; color: #172b49; font-size: 1.8rem; font-weight: 700; letter-spacing: -.035em; }
        .login-subtitle { margin: 0 0 30px; color: #718096; font-size: .95rem; }
        .login-form-wrap .form-label { margin-bottom: 8px; color: #263b59; font-size: .87rem; font-weight: 600; }
        .login-form-wrap .form-control { min-height: 48px; padding: 11px 13px; border-color: #d9e3f0; border-radius: 9px; font-size: .95rem; }
        .login-form-wrap .form-control:focus { border-color: #6b9df4; box-shadow: 0 0 0 .22rem rgba(47,111,237,.13); }
        .login-options { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin: 18px 0 24px; }
        .login-options .form-check-label { color: #64748b; font-size: .84rem; }
        .login-options .form-check-input:checked { background-color: #1763d1; border-color: #1763d1; }
        .login-link { color: #1763d1; font-size: .84rem; font-weight: 600; text-decoration: none; }
        .login-link:hover { color: #124fa9; text-decoration: underline; }
        .login-submit { min-height: 49px; border: 0; border-radius: 9px; background: #1763d1; font-size: .96rem; font-weight: 650; box-shadow: 0 7px 15px rgba(23,99,209,.17); }
        .login-submit:hover { background: #1253b4; }
        .login-submit i { margin-left: 7px; }
        .login-form-wrap .alert { font-size: .88rem; }
        @media (max-width: 767.98px) {
            .login-page { display: block; padding: 0; }
            .login-frame { display: flex; flex-direction: column; min-height: 100vh; min-height: 100svh; }
            .login-intro { min-height: 235px; padding: 24px; }
            .login-brand { padding: 9px 12px; }
            .login-brand img { width: 172px; }
            .login-copy { margin: 26px 0 0; }
            .login-copy h1 { margin-bottom: 8px; font-size: 1.5rem; }
            .login-copy p, .login-eyebrow, .login-features, .login-footnote { display: none; }
            .login-form-panel { padding: 32px 24px 36px; }
        }
        @media (max-width: 420px) {
            .login-options { align-items: flex-start; flex-direction: column; }
        }
    </style>
@endpush

@section('content')
    <main class="login-page">
        <div class="login-frame">
            <section class="login-intro" aria-label="KofiKod business management">
                <a class="login-brand" href="{{ route('login') }}" aria-label="KofiKod home">
                    <img src="{{ asset('images/kofikod-horizontal.png') }}" alt="KofiKod">
                </a>

                <div class="login-copy">
                    <span class="login-eyebrow">Business management</span>
                    <h1>Your business documents, all in one place.</h1>
                    <p>Create and manage client records, quotations, invoices, and receipts from one simple workspace.</p>

                    <div class="login-features" aria-label="Workspace features">
                        <div class="login-feature"><i class="bi bi-people" aria-hidden="true"></i><span>Client records</span></div>
                        <div class="login-feature"><i class="bi bi-file-earmark-text" aria-hidden="true"></i><span>Quotations</span></div>
                        <div class="login-feature"><i class="bi bi-receipt" aria-hidden="true"></i><span>Invoices</span></div>
                        <div class="login-feature"><i class="bi bi-wallet2" aria-hidden="true"></i><span>Payment receipts</span></div>
                    </div>
                </div>

                <div class="login-footnote">KofiKod Services</div>
            </section>

            <section class="login-form-panel" aria-labelledby="login-heading">
                <div class="login-form-wrap">
                    <h2 id="login-heading">Welcome back</h2>
                    <p class="login-subtitle">Sign in to continue to your workspace.</p>

                    <x-auth-session-status class="mb-3" :status="session('status')" />

                    @if($errors->has('email'))
                        <div class="alert alert-danger py-2" role="alert">{{ $errors->first('email') }}</div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Email address</label>
                            <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="you@company.com">
                        </div>

                        <div class="mb-1">
                            <label for="password" class="form-label">Password</label>
                            <input id="password" type="password" name="password" class="form-control" required autocomplete="current-password" placeholder="Enter your password">
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <div class="login-options">
                            <div class="form-check">
                                <input id="remember" class="form-check-input" type="checkbox" name="remember" value="1" @checked(old('remember'))>
                                <label class="form-check-label" for="remember">Remember me</label>
                            </div>

                            @if(Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="login-link">Forgot password?</a>
                            @endif
                        </div>

                        <button type="submit" class="btn btn-primary login-submit w-100">Sign in <i class="bi bi-arrow-right" aria-hidden="true"></i></button>
                    </form>
                </div>
            </section>
        </div>
    </main>
@endsection
