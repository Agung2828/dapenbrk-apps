@extends('layout.user.index')

@section('title', 'WBS - Dana Pensiun Bank Riau Kepri')

@section('content')
    <!DOCTYPE html>
    <html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>WBS - Dana Pensiun Bank Riau Kepri</title>
        <link rel="icon" type="image/png" href="{{ asset('image/logodapenbrk.png') }}">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
            rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
        <style>
            :root {
                --navy: #1e3c72;
                --blue: #2a5298;
                --gold: #fbbf24;
                --amber: #f59e0b;
                --red: #dc3545;
                --red2: #b91c1c;
                --green: #10b981;
                --ember: #d9570f;
                --cyan: #22d3ee;
                --bg: #f5f7fa;
                --line: #e5e7eb;
                --muted: #6b7280;
                --ink: #333
            }

            .wbs-main,
            .wbs-main *,
            .wbs-main *::before,
            .wbs-main *::after {
                box-sizing: border-box
            }

            .wbs-main :where(h1, h2, h3, h4, p, ul, ol) {
                margin: 0;
                padding: 0
            }

            .wbs-main {
                padding-top: 1px;
                font-family: 'Plus Jakarta Sans', 'Segoe UI', Tahoma, sans-serif;
                background: radial-gradient(700px 320px at 92% 0, rgba(251, 191, 36, .12), transparent 60%), radial-gradient(700px 320px at 0 38%, rgba(220, 53, 69, .06), transparent 60%), var(--bg);
                color: var(--ink);
                line-height: 1.6
            }

            html {
                scroll-behavior: smooth
            }

            /* ===== Loader & backsound ===== */
            #loader-wrapper {
                position: fixed;
                inset: 0;
                z-index: 99999;
                background: rgba(0, 0, 0, .75);
                display: flex;
                justify-content: center;
                align-items: center;
                transition: opacity .2s ease-out, visibility .2s ease-out
            }

            #loader-wrapper.loader-hide {
                opacity: 0;
                visibility: hidden
            }

            .pulsing-logo {
                width: 100px;
                animation: pulse 2s ease-in-out infinite
            }

            @keyframes pulse {

                0%,
                100% {
                    transform: scale(1)
                }

                50% {
                    transform: scale(1.1)
                }
            }

            .backsound-toggle {
                position: fixed;
                bottom: 30px;
                left: 30px;
                z-index: 9999;
                width: 50px;
                height: 50px;
                border-radius: 50%;
                background: rgba(0, 0, 0, .7);
                color: #fff;
                border: none;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                font-size: 1.3rem;
                box-shadow: 0 4px 15px rgba(0, 0, 0, .3);
                transition: .3s
            }

            .backsound-toggle:hover {
                transform: scale(1.1);
                background: rgba(0, 0, 0, .85)
            }

            /* ===== Header buttons (selaras Profil/Kepesertaan) ===== */
            .logo-section .logo {
                display: flex;
                align-items: center;
                gap: 10px
            }

            .logo-secondary {
                height: 45px;
                width: auto;
                object-fit: contain
            }

            .nav-download,
            .nav-kontak {
                border: 2px solid transparent;
                color: #fff !important;
                padding: 10px 18px;
                border-radius: 8px;
                margin-left: 10px;
                font-weight: 600;
                font-size: .95rem;
                display: inline-flex;
                align-items: center;
                gap: 8px;
                transition: .3s
            }

            .nav-download {
                background: rgba(234, 90, 12, .75);
                box-shadow: 0 2px 8px rgba(234, 90, 12, .35)
            }

            .nav-download:hover {
                background: #fff;
                color: #ea5a0c !important;
                border-color: #ea5a0c;
                transform: translateY(-2px)
            }

            .nav-kontak {
                background: rgba(186, 152, 2, .85);
                box-shadow: 0 2px 8px rgba(44, 82, 130, .25)
            }

            .nav-kontak:hover {
                background: #fff;
                color: #988904 !important;
                border-color: #82682c;
                transform: translateY(-2px)
            }

            @media(max-width:991px) {

                .main-nav .nav-download,
                .main-nav .nav-kontak {
                    display: none
                }
            }

            .container {
                max-width: 1200px;
                margin: 0 auto;
                padding: 0 2rem
            }

            #pageProgress {
                position: fixed;
                top: 0;
                left: 0;
                height: 3px;
                width: 0;
                background: linear-gradient(90deg, var(--red), var(--gold));
                z-index: 9998;
                transition: width .1s linear
            }

            /* ===== Kartu utama + tab (segmented pill + sliding indicator) ===== */
            .wbs-card {
                position: relative;
                z-index: 2;
                margin: 0 auto 60px
            }

            .wbs-tabs {
                position: relative;
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 6px;
                max-width: 600px;
                margin: 40px auto 44px;
                background: #fff;
                border-radius: 22px;
                padding: 8px;
                box-shadow: 0 14px 34px rgba(30, 60, 114, .16)
            }

            .wbs-tab-bg {
                position: absolute;
                top: 8px;
                bottom: 8px;
                left: 8px;
                border-radius: 15px;
                background: linear-gradient(135deg, var(--red), var(--gold));
                box-shadow: 0 8px 18px rgba(220, 53, 69, .35);
                transition: transform .35s cubic-bezier(.4, 0, .2, 1), width .35s;
                z-index: 0
            }

            .wbs-tab {
                position: relative;
                z-index: 1;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 5px;
                padding: 15px 6px;
                border: none;
                border-radius: 15px;
                background: transparent;
                cursor: pointer;
                font-family: inherit;
                color: var(--muted);
                font-weight: 800;
                font-size: 13.5px;
                transition: color .3s
            }

            .wbs-tab i {
                font-size: 20px;
                transition: transform .3s
            }

            .wbs-tab.active {
                color: #fff
            }

            .wbs-tab.active i {
                transform: translateY(-2px) scale(1.05)
            }

            .tab-content {
                display: none
            }

            .tab-content.active {
                display: block;
                animation: tabIn .4s ease
            }

            @keyframes tabIn {
                from {
                    opacity: 0;
                    transform: translateY(10px)
                }

                to {
                    opacity: 1;
                    transform: none
                }
            }

            .h-title {
                text-align: center;
                font-size: clamp(24px, 4vw, 34px);
                font-weight: 800;
                color: var(--navy)
            }

            .h-title::after {
                content: '';
                display: block;
                width: 80px;
                height: 4px;
                margin: 10px auto 0;
                border-radius: 2px;
                background: linear-gradient(90deg, var(--red), var(--gold))
            }

            .h-sub {
                text-align: center;
                font-size: 14.5px;
                color: var(--muted);
                margin: 12px 0 22px
            }

            .pill-row {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 8px;
                margin: 0 0 34px
            }

            .pill-row span {
                display: inline-flex;
                align-items: center;
                gap: 7px;
                padding: 7px 14px;
                border-radius: 50px;
                background: #fff5f5;
                color: var(--red2);
                font-size: 12.5px;
                font-weight: 700;
                border: 1px solid #fecaca;
                transition: .25s
            }

            .pill-row span i {
                color: var(--amber)
            }

            .pill-row span:hover {
                background: var(--gold);
                border-color: var(--gold);
                color: var(--navy);
                transform: translateY(-2px)
            }

            .block-title {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 8px;
                text-align: center;
                font-size: clamp(20px, 3vw, 26px);
                font-weight: 800;
                color: var(--navy);
                margin: 72px 0 28px
            }

            .block-title::before {
                content: '';
                order: 1;
                width: 70px;
                height: 4px;
                border-radius: 4px;
                background: linear-gradient(90deg, var(--red), var(--gold))
            }

            .spy-count {
                font-size: 12px;
                font-weight: 700;
                background: #fff5f5;
                color: var(--red2);
                padding: 4px 12px;
                border-radius: 50px
            }

            .scroll-hint {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                font-size: 13px;
                color: var(--muted);
                margin: -6px 0 18px
            }

            .scroll-hint i {
                color: var(--amber);
                animation: bob 1.4s ease-in-out infinite
            }

            @keyframes bob {

                0%,
                100% {
                    transform: translateY(-2px)
                }

                50% {
                    transform: translateY(4px)
                }
            }

            .quote-box {
                max-width: 860px;
                margin: 0 auto;
                text-align: center;
                font-size: 16px;
                color: #374151
            }

            .quote-box::before {
                content: '\f10d';
                font-family: 'Font Awesome 6 Free';
                font-weight: 900;
                display: block;
                font-size: 30px;
                color: var(--gold);
                margin-bottom: 12px
            }

            /* ===== Scroll-spy vertikal (dipakai Kategori) ===== */
            .spy {
                --dot: 54px;
                --pl: 84px;
                --dt: 14px;
                position: relative;
                max-width: 860px;
                margin: 0 auto
            }

            .spy.sm {
                --dot: 42px;
                --pl: 68px;
                --dt: 10px
            }

            .spy-rail {
                position: absolute;
                left: calc(var(--dot)/2 - 2px);
                top: 0;
                width: 4px;
                height: 0;
                border-radius: 4px;
                background: var(--line)
            }

            .spy-fill {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                height: 0;
                border-radius: 4px;
                background: linear-gradient(var(--red), var(--gold));
                box-shadow: 0 0 12px rgba(220, 53, 69, .4)
            }

            .spy-item {
                position: relative;
                padding: 0 0 20px var(--pl);
                cursor: pointer
            }

            .spy-item:last-child {
                padding-bottom: 0
            }

            .spy-dot {
                position: absolute;
                left: 0;
                top: var(--dt);
                width: var(--dot);
                height: var(--dot);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: 800;
                font-size: calc(var(--dot)*.3);
                background: #fff;
                color: var(--muted);
                border: 3px solid var(--line);
                transition: .4s;
                z-index: 1
            }

            .spy-item.passed .spy-dot {
                background: linear-gradient(135deg, var(--navy), var(--blue));
                color: #fff;
                border-color: transparent
            }

            .spy-item.active .spy-dot {
                background: linear-gradient(135deg, var(--red), var(--gold));
                color: #fff;
                border-color: #fff;
                transform: scale(1.14);
                box-shadow: 0 0 0 6px rgba(220, 53, 69, .18)
            }

            .spy-card {
                position: relative;
                overflow: hidden;
                background: #fff;
                border: 2px solid var(--line);
                border-radius: 18px;
                padding: 22px 24px;
                opacity: .55;
                transform: scale(.97);
                transform-origin: left center;
                transition: .45s
            }

            .spy-item.passed .spy-card {
                opacity: .85;
                transform: scale(.985)
            }

            .spy-item.active .spy-card {
                opacity: 1;
                transform: scale(1);
                border-color: var(--gold);
                box-shadow: 0 16px 36px rgba(245, 158, 11, .18)
            }

            .spy-card::before {
                content: '';
                position: absolute;
                left: 0;
                top: 0;
                bottom: 0;
                width: 5px;
                background: linear-gradient(var(--red), var(--gold));
                transform: scaleY(0);
                transform-origin: top;
                transition: transform .5s
            }

            .spy-item.active .spy-card::before {
                transform: scaleY(1)
            }

            .spy-card h4 {
                color: var(--navy);
                font-size: 17px;
                margin-bottom: 6px
            }

            .spy-card p {
                font-size: 14px;
                color: #555
            }

            .spy.sm .spy-card {
                padding: 15px 20px;
                border-radius: 14px
            }

            .spy.sm .spy-card h4 {
                font-size: 15.5px;
                margin: 0
            }

            .spy.sm .spy-card p {
                font-size: 13.5px;
                margin-top: 4px
            }

            @media(max-width:768px) {
                .spy {
                    --dot: 44px;
                    --pl: 62px
                }

                .spy.sm {
                    --dot: 36px;
                    --pl: 52px
                }

                .spy-card {
                    padding: 16px
                }
            }

            /* =========================================================
                                               PROSEDUR PELAPORAN WBS — PREMIUM CORPORATE ZIGZAG TIMELINE
                                               Semua selector diawali .wbs-process / .wbs-* agar terisolasi.
                                               Palet DapenBRK hanya berlaku di dalam .wbs-process.
                                               ========================================================= */
            .wbs-process {
                --wp-navy: #16345C;
                --wp-blue: #285581;
                --wp-gold: #C7A45A;
                --wp-light: #EAF2FC;
                --wp-soft: #F5F8FC;
                --wp-text: #526174;
                --wp-ok: #16834A;
                --wp-bad: #B91C1C;
                position: relative;
                isolation: isolate;
                width: min(1320px, calc(100vw - 24px));
                margin: 72px 0 0 50%;
                transform: translateX(-50%);
                padding: 52px 32px 44px;
                border-radius: 28px;
                overflow: hidden;
                color: var(--wp-text);
                background-color: #fff;
                background-image: var(--wbs-bg, none);
                background-repeat: no-repeat;
                background-size: cover;
                background-position: right center;
                border: 1px solid var(--wp-light);
                box-shadow: 0 18px 50px rgba(22, 52, 92, .08)
            }

            .wbs-process .wbs-sr {
                position: absolute;
                width: 1px;
                height: 1px;
                margin: -1px;
                padding: 0;
                overflow: hidden;
                clip: rect(0, 0, 0, 0);
                white-space: nowrap;
                border: 0
            }

            .wbs-process-head {
                text-align: center;
                max-width: 720px;
                margin: 0 auto 52px
            }

            .wbs-process-head::before {
                content: '';
                display: block;
                width: 58px;
                height: 6px;
                margin: 0 auto 18px;
                border-radius: 6px;
                background: linear-gradient(90deg, var(--wp-navy) 0 58%, var(--wp-gold) 58% 100%)
            }

            .wbs-process-title {
                font-size: clamp(26px, 4vw, 38px);
                font-weight: 800;
                line-height: 1.2;
                color: var(--wp-navy)
            }

            .wbs-process-sub {
                margin-top: 10px;
                font-size: 15px;
                color: var(--wp-text)
            }

            .wbs-zigzag {
                position: relative
            }

            .wbs-connector {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                height: 100%;
                z-index: 0;
                pointer-events: none;
                overflow: visible;
                display: none
            }

            .wbs-conn-halo {
                fill: none;
                stroke: rgba(40, 85, 129, .14);
                stroke-width: 8;
                stroke-linecap: round;
                stroke-linejoin: round
            }

            .wbs-conn-line {
                fill: none;
                stroke: var(--wp-navy);
                stroke-width: 3;
                stroke-linecap: round;
                stroke-linejoin: round
            }

            .wbs-conn-line.is-yes {
                stroke: var(--wp-ok)
            }

            .wbs-conn-dot {
                fill: var(--wp-gold);
                stroke: #fff;
                stroke-width: 2;
                opacity: 0
            }

            .wbs-conn-arrow {
                fill: var(--wp-navy);
                opacity: 0
            }

            .wbs-conn-arrow.is-yes {
                fill: var(--wp-ok)
            }

            .wbs-yes-label {
                display: none;
                position: absolute;
                z-index: 3;
                transform: translate(-50%, -50%);
                align-items: center;
                gap: 4px;
                padding: 3px 10px;
                border-radius: 50px;
                background: var(--wp-ok);
                color: #fff;
                font-size: 11px;
                font-weight: 800;
                letter-spacing: .05em;
                border: 2px solid #fff;
                box-shadow: 0 6px 14px rgba(22, 131, 74, .3);
                opacity: 0;
                transition: opacity .4s ease
            }

            .wbs-yes-label.is-on {
                opacity: 1
            }

            .wbs-steps {
                list-style: none;
                position: relative;
                z-index: 1;
                margin: 0;
                padding: 0
            }

            .wbs-step {
                position: relative;
                z-index: 1
            }

            /* ----- animasi masuk (hanya aktif jika JS berjalan) ----- */
            .wbs-process.wbs-js .wbs-step {
                opacity: 0;
                transform: translateY(26px)
            }

            .wbs-process.wbs-js .wbs-step.is-visible {
                opacity: 1;
                transform: none;
                transition: opacity .7s ease var(--d, 0s), transform .7s cubic-bezier(.2, .8, .2, 1) var(--d, 0s)
            }

            /* ----- kartu ----- */
            .wbs-step-card {
                position: relative;
                padding: 30px 16px 18px;
                text-align: center;
                background: #fff;
                border: 1px solid var(--wp-light);
                border-radius: 20px;
                box-shadow: 0 10px 28px rgba(22, 52, 92, .08);
                transition: transform .35s ease, box-shadow .35s ease, border-color .35s ease
            }

            .wbs-step-card:hover {
                transform: translateY(-5px);
                border-color: var(--wp-blue);
                box-shadow: 0 18px 38px rgba(22, 52, 92, .15)
            }

            .wbs-step-number {
                position: absolute;
                top: -17px;
                left: 16px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                min-width: 52px;
                height: 38px;
                padding: 0 16px 0 14px;
                border-radius: 12px 12px 12px 4px;
                background: var(--wp-navy);
                color: #fff;
                font-size: 18px;
                font-weight: 800;
                letter-spacing: .02em;
                box-shadow: 0 8px 16px rgba(22, 52, 92, .25)
            }

            .wbs-step-number::after {
                content: '';
                position: absolute;
                right: 0;
                top: 8px;
                bottom: 8px;
                width: 4px;
                border-radius: 4px 0 0 4px;
                background: var(--wp-gold)
            }

            .wbs-process.wbs-js .wbs-step-number {
                opacity: 0;
                transform: scale(.75)
            }

            .wbs-process.wbs-js .wbs-step.is-visible .wbs-step-number {
                opacity: 1;
                transform: none;
                transition: opacity .5s ease calc(var(--d, 0s) + .25s), transform .5s ease-out calc(var(--d, 0s) + .25s)
            }

            .wbs-step-media {
                width: 72px;
                height: 72px;
                margin: 4px auto 10px;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 20px;
                background: var(--wp-light);
                color: var(--wp-navy);
                font-size: 30px;
                transition: transform .3s ease
            }

            .wbs-step-media.has-img {
                background: transparent;
                width: 84px;
                height: 84px
            }

            .wbs-step-media img {
                display: block;
                width: 100%;
                height: 100%;
                object-fit: contain
            }

            .wbs-step-card:hover .wbs-step-media {
                transform: scale(1.06)
            }

            .wbs-step-title {
                font-size: 16px;
                line-height: 1.3;
                font-weight: 800;
                color: var(--wp-navy)
            }

            .wbs-step-title::after {
                content: '';
                display: block;
                width: 30px;
                height: 3px;
                margin: 8px auto 0;
                border-radius: 3px;
                background: var(--wp-gold)
            }

            .wbs-step-desc {
                margin-top: 10px;
                font-size: 13px;
                line-height: 1.55;
                color: var(--wp-text)
            }

            .wbs-step-chips {
                list-style: none;
                display: grid;
                grid-template-columns: repeat(var(--n, 3), minmax(0, 1fr));
                gap: 6px;
                margin-top: 14px;
                padding-top: 12px;
                border-top: 1px solid var(--wp-light)
            }

            .wbs-chip {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 5px;
                font-size: 10.5px;
                font-weight: 700;
                line-height: 1.25;
                color: var(--wp-navy);
                overflow-wrap: anywhere
            }

            .wbs-chip-icon {
                width: 36px;
                height: 36px;
                flex-shrink: 0;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 50%;
                background: var(--wp-light);
                color: var(--wp-blue);
                font-size: 14px;
                transition: transform .25s ease
            }

            .wbs-chip-icon img {
                width: 100%;
                height: 100%;
                object-fit: contain
            }

            .wbs-chip:hover .wbs-chip-icon {
                transform: scale(1.1)
            }

            .wbs-step-chips[data-count="1"] .wbs-chip {
                flex-direction: row;
                justify-content: center;
                text-align: left;
                font-size: 11.5px
            }

            /* ----- percabangan keputusan tahap 03 ----- */
            .wbs-decision {
                margin-top: 14px
            }

            .wbs-pill {
                display: inline-flex;
                align-items: center;
                gap: 5px;
                padding: 3px 11px;
                border-radius: 50px;
                color: #fff;
                font-size: 11px;
                font-weight: 800;
                letter-spacing: .05em
            }

            .wbs-pill-yes {
                background: var(--wp-ok)
            }

            .wbs-pill-no {
                background: var(--wp-bad)
            }

            .wbs-branch-yes {
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                gap: 6px;
                padding: 10px 12px;
                border-radius: 14px;
                background: #effaf3;
                border: 1px solid #bfe6cf;
                color: #14532d;
                font-size: 12px;
                line-height: 1.45;
                text-align: left
            }

            .wbs-branch-no {
                position: relative;
                margin-top: 6px;
                padding-top: 52px
            }

            .wbs-branch-no .wbs-pill-no {
                position: absolute;
                top: 0;
                left: 50%;
                transform: translateX(-50%);
                z-index: 1
            }

            .wbs-branch-no::before {
                content: '';
                position: absolute;
                left: 50%;
                top: 22px;
                height: 22px;
                width: 2px;
                margin-left: -1px;
                background: var(--wp-bad);
                transform-origin: top
            }

            .wbs-branch-no::after {
                content: '';
                position: absolute;
                left: 50%;
                top: 42px;
                margin-left: -5px;
                border: 5px solid transparent;
                border-top: 8px solid var(--wp-bad);
                border-bottom: 0
            }

            .wbs-process.wbs-js .wbs-decision {
                opacity: 0;
                transform: translateY(10px)
            }

            .wbs-process.wbs-js .wbs-branch-no::before {
                transform: scaleY(0)
            }

            .wbs-process.wbs-js .wbs-branch-no::after {
                opacity: 0
            }

            .wbs-process.wbs-js .wbs-step.is-visible .wbs-decision {
                opacity: 1;
                transform: none;
                transition: opacity .6s ease calc(var(--d, 0s) + .55s), transform .6s ease calc(var(--d, 0s) + .55s)
            }

            .wbs-process.wbs-js .wbs-step.is-visible .wbs-branch-no::before {
                transform: scaleY(1);
                transition: transform .45s ease calc(var(--d, 0s) + 1s)
            }

            .wbs-process.wbs-js .wbs-step.is-visible .wbs-branch-no::after {
                opacity: 1;
                transition: opacity .3s ease calc(var(--d, 0s) + 1.4s)
            }

            .wbs-reject {
                display: flex;
                gap: 10px;
                align-items: flex-start;
                padding: 11px 12px;
                border-radius: 14px;
                background: #fef2f2;
                border: 1px solid #f5b5b5;
                color: #7f1d1d;
                font-size: 12px;
                line-height: 1.45;
                text-align: left
            }

            .wbs-reject-icon {
                flex-shrink: 0;
                margin-top: 1px;
                font-size: 20px;
                color: var(--wp-bad)
            }

            .wbs-reject strong {
                display: block;
                font-size: 13px;
                color: var(--wp-bad)
            }

            /* ----- trust indicators ----- */
            .wbs-trust-indicators {
                list-style: none;
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                max-width: 900px;
                margin: 56px auto 0;
                padding: 0;
                background: #fff;
                border: 1px solid var(--wp-light);
                border-radius: 18px;
                box-shadow: 0 10px 28px rgba(22, 52, 92, .08)
            }

            .wbs-trust-indicators li {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 12px;
                padding: 18px 16px;
                font-size: 14.5px;
                font-weight: 700;
                color: var(--wp-navy)
            }

            .wbs-trust-indicators li+li {
                border-left: 1px solid var(--wp-light)
            }

            .wbs-trust-icon {
                width: 40px;
                height: 40px;
                flex-shrink: 0;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 50%;
                background: var(--wp-light);
                color: var(--wp-blue);
                font-size: 17px
            }

            /* ===== Tablet & mobile: garis tengah/kiri + kartu bergantian ===== */
            @media (max-width: 1279px) {
                .wbs-process {
                    background-size: 100% auto;
                    background-position: right top
                }

                .wbs-steps {
                    display: grid;
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                    column-gap: 56px;
                    row-gap: 34px;
                    padding: 8px 0
                }

                .wbs-steps::before,
                .wbs-steps::after {
                    content: '';
                    position: absolute;
                    left: 50%;
                    top: 0;
                    bottom: 0;
                    width: 3px;
                    margin-left: -1.5px;
                    border-radius: 3px
                }

                .wbs-steps::before {
                    background: rgba(40, 85, 129, .18)
                }

                .wbs-steps::after {
                    z-index: 0;
                    background: linear-gradient(var(--wp-navy), var(--wp-blue));
                    transform-origin: top;
                    transform: scaleY(var(--wbs-p, 1))
                }

                .wbs-step:nth-child(odd) {
                    grid-column: 1
                }

                .wbs-step:nth-child(even) {
                    grid-column: 2
                }

                .wbs-step:nth-child(1) {
                    grid-row: 1
                }

                .wbs-step:nth-child(2) {
                    grid-row: 2
                }

                .wbs-step:nth-child(3) {
                    grid-row: 3
                }

                .wbs-step:nth-child(4) {
                    grid-row: 4
                }

                .wbs-step:nth-child(5) {
                    grid-row: 5
                }

                .wbs-step:nth-child(n+2) {
                    margin-top: -40px
                }

                .wbs-step::before,
                .wbs-step::after {
                    content: '';
                    position: absolute;
                    pointer-events: none
                }

                .wbs-step::before {
                    top: 63px;
                    width: 14px;
                    height: 14px;
                    border-radius: 50%;
                    background: #fff;
                    border: 3px solid var(--wp-navy);
                    z-index: 2
                }

                .wbs-step::after {
                    top: 69px;
                    width: 28px;
                    height: 2px;
                    background: var(--wp-gold)
                }

                .wbs-step:nth-child(odd)::before {
                    right: -35px
                }

                .wbs-step:nth-child(odd)::after {
                    right: -28px
                }

                .wbs-step:nth-child(even)::before {
                    left: -35px
                }

                .wbs-step:nth-child(even)::after {
                    left: -28px
                }

                .wbs-step-card {
                    padding-top: 32px
                }

                .wbs-step-desc {
                    font-size: 13.5px
                }

                .wbs-step-chips {
                    --chip-w: 60px
                }

                .wbs-chip {
                    font-size: 11px
                }
            }

            /* ===== Mobile: vertical timeline dirancang khusus ===== */
            @media (max-width: 767px) {
                .wbs-process {
                    padding: 36px 14px 32px;
                    border-radius: 22px;
                    margin-top: 48px
                }

                .wbs-process-head {
                    margin-bottom: 40px
                }

                .wbs-steps {
                    grid-template-columns: minmax(0, 1fr);
                    row-gap: 34px;
                    padding: 8px 0 8px 40px
                }

                .wbs-steps::before,
                .wbs-steps::after {
                    left: 14px
                }

                .wbs-step:nth-child(n) {
                    grid-column: 1;
                    grid-row: auto;
                    margin-top: 0
                }

                .wbs-step:nth-child(n)::before {
                    right: auto;
                    left: -33px
                }

                .wbs-step:nth-child(n)::after {
                    right: auto;
                    left: -19px;
                    width: 19px
                }

                .wbs-step-title {
                    font-size: 16.5px
                }

                .wbs-trust-indicators {
                    grid-template-columns: minmax(0, 1fr);
                    margin-top: 40px
                }

                .wbs-trust-indicators li {
                    justify-content: flex-start;
                    padding: 14px 18px
                }

                .wbs-trust-indicators li+li {
                    border-left: 0;
                    border-top: 1px solid var(--wp-light)
                }
            }

            /* ===== Desktop: zigzag 5 kolom + konektor SVG melengkung ===== */
            @media (min-width: 1280px) {
                .wbs-steps {
                    display: grid;
                    grid-template-columns: repeat(5, minmax(0, 1fr));
                    column-gap: 48px;
                    align-items: start;
                    padding: 0
                }

                .wbs-step:nth-child(n) {
                    grid-column: auto;
                    grid-row: 1;
                    margin-top: 0
                }

                .wbs-step:nth-child(even) {
                    margin-top: 96px
                }

                .wbs-connector {
                    display: block
                }

                .wbs-yes-label {
                    display: inline-flex
                }
            }

            @media (prefers-reduced-motion: reduce) {

                .wbs-process *,
                .wbs-process *::before,
                .wbs-process *::after {
                    transition: none !important;
                    animation: none !important
                }

                .wbs-process.wbs-js .wbs-step,
                .wbs-process.wbs-js .wbs-step-number,
                .wbs-process.wbs-js .wbs-decision {
                    opacity: 1 !important;
                    transform: none !important
                }

                .wbs-process.wbs-js .wbs-branch-no::before {
                    transform: scaleY(1) !important
                }

                .wbs-process.wbs-js .wbs-branch-no::after {
                    opacity: 1 !important
                }
            }

            /* ===== Jaminan & Kontak ===== */
            .safe-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
                gap: 16px;
                margin-top: 8px
            }

            .safe-item {
                display: flex;
                gap: 14px;
                padding: 18px;
                border-radius: 14px;
                background: #ecfdf5;
                border: 1px solid #a7f3d0;
                font-size: 13.5px;
                color: #065f46
            }

            .safe-item i {
                flex-shrink: 0;
                width: 38px;
                height: 38px;
                border-radius: 50%;
                background: var(--green);
                color: #fff;
                display: flex;
                align-items: center;
                justify-content: center
            }

            .contact-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
                gap: 14px;
                max-width: 760px;
                margin: 0 auto
            }

            .contact-card {
                display: flex;
                align-items: center;
                gap: 14px;
                padding: 16px 18px;
                border-radius: 14px;
                background: #f8fafc;
                border: 1px solid var(--line);
                text-decoration: none;
                color: var(--navy);
                transition: .25s
            }

            .contact-card:hover {
                border-color: var(--gold);
                transform: translateY(-3px);
                box-shadow: 0 10px 22px rgba(0, 0, 0, .08)
            }

            .contact-card .ic {
                width: 44px;
                height: 44px;
                border-radius: 12px;
                background: linear-gradient(135deg, var(--navy), var(--blue));
                color: #fff;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 18px;
                flex-shrink: 0
            }

            .contact-card small {
                display: block;
                color: var(--muted);
                font-size: 12px
            }

            .contact-card strong {
                font-size: 14.5px;
                word-break: break-all
            }

            /* ===== Form Pelaporan - Stepper ===== */
            #pelaporan {
                max-width: 820px;
                margin: 0 auto
            }

            .stepper {
                display: flex;
                align-items: center;
                margin-bottom: 8px
            }

            .st-dot {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 6px;
                flex-shrink: 0;
                width: 64px
            }

            .st-dot .c {
                width: 36px;
                height: 36px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: 800;
                font-size: 14px;
                background: #fff;
                color: var(--muted);
                border: 2px solid var(--line);
                transition: .3s
            }

            .st-dot span {
                font-size: 11.5px;
                font-weight: 700;
                color: var(--muted);
                text-align: center;
                line-height: 1.2
            }

            .st-dot.done .c {
                background: var(--green);
                border-color: var(--green);
                color: #fff
            }

            .st-dot.current .c {
                background: linear-gradient(135deg, var(--red), var(--gold));
                border-color: transparent;
                color: #fff;
                box-shadow: 0 0 0 5px rgba(220, 53, 69, .2)
            }

            .st-dot.current span {
                color: var(--navy)
            }

            .st-line {
                flex: 1;
                height: 3px;
                background: var(--line);
                margin-bottom: 22px;
                border-radius: 3px;
                overflow: hidden
            }

            .st-line i {
                display: block;
                height: 100%;
                width: 0;
                background: var(--green);
                transition: width .4s ease
            }

            .st-line.done i {
                width: 100%
            }

            .step {
                display: none
            }

            .step.active {
                display: block;
                animation: tabIn .35s ease
            }

            .step-head {
                margin: 22px 0 18px
            }

            .step-head h3 {
                font-size: 19px;
                font-weight: 800;
                color: var(--navy)
            }

            .step-head p {
                font-size: 13.5px;
                color: var(--muted)
            }

            .anon-toggle {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 14px
            }

            .anon-option {
                position: relative;
                display: flex;
                gap: 14px;
                align-items: flex-start;
                padding: 20px 18px;
                border: 2px solid var(--line);
                border-radius: 16px;
                cursor: pointer;
                transition: .25s;
                background: #fff
            }

            .anon-option input {
                position: absolute;
                opacity: 0
            }

            .anon-option .ic {
                width: 46px;
                height: 46px;
                border-radius: 14px;
                background: var(--bg);
                color: var(--blue);
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 20px;
                flex-shrink: 0;
                transition: .25s
            }

            .anon-option strong {
                display: block;
                color: var(--navy);
                font-size: 15px
            }

            .anon-option .desc {
                font-size: 12.5px;
                color: var(--muted)
            }

            .anon-option:hover {
                border-color: var(--blue)
            }

            .anon-option.checked {
                border-color: var(--blue);
                background: #eff6ff;
                box-shadow: 0 8px 20px rgba(42, 82, 152, .15)
            }

            .anon-option.checked .ic {
                background: linear-gradient(135deg, var(--navy), var(--blue));
                color: #fff
            }

            .anon-option.checked::after {
                content: '\f058';
                font-family: 'Font Awesome 6 Free';
                font-weight: 900;
                position: absolute;
                top: 12px;
                right: 14px;
                color: var(--green);
                font-size: 18px
            }

            .form-grid {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 0 18px
            }

            .form-group {
                display: flex;
                flex-direction: column;
                gap: 6px;
                margin-bottom: 18px
            }

            .form-group label {
                font-size: 14px;
                font-weight: 700;
                color: #374151
            }

            .form-group label .req {
                color: var(--red)
            }

            .form-group input,
            .form-group select,
            .form-group textarea {
                padding: 13px 14px;
                border: 1.5px solid var(--line);
                border-radius: 10px;
                font-size: 14.5px;
                font-family: inherit;
                width: 100%;
                background: #fff;
                transition: .2s
            }

            .form-group input:focus,
            .form-group select:focus,
            .form-group textarea:focus {
                outline: none;
                border-color: var(--blue);
                box-shadow: 0 0 0 4px rgba(42, 82, 152, .12)
            }

            .form-group.invalid input,
            .form-group.invalid select,
            .form-group.invalid textarea {
                border-color: var(--red)
            }

            .form-group small.help {
                color: var(--muted);
                font-size: 12.5px
            }

            .form-group.full {
                grid-column: 1/-1
            }

            .review-box {
                display: grid;
                gap: 16px
            }

            .rv-group {
                background: #fff;
                border: 1.5px solid var(--line);
                border-radius: 16px;
                overflow: hidden;
                box-shadow: 0 6px 18px rgba(30, 60, 114, .06)
            }

            .rv-head {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 14px 18px;
                background: linear-gradient(135deg, var(--navy), var(--blue))
            }

            .rv-head h4 {
                font-size: 15px;
                font-weight: 800;
                color: #fff
            }

            .rv-ic {
                width: 34px;
                height: 34px;
                border-radius: 10px;
                background: rgba(255, 255, 255, .18);
                color: var(--gold);
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 15px;
                flex-shrink: 0
            }

            .rv-body {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 14px 20px;
                padding: 18px
            }

            .rv-field.full {
                grid-column: 1/-1
            }

            .rv-field small {
                display: flex;
                align-items: center;
                gap: 6px;
                font-size: 12px;
                font-weight: 700;
                color: var(--muted);
                text-transform: uppercase;
                letter-spacing: .05em;
                margin-bottom: 5px
            }

            .rv-field small i {
                color: var(--amber);
                font-size: 12px
            }

            .rv-val {
                background: #f8fafc;
                border: 1px solid var(--line);
                border-left: 4px solid var(--gold);
                border-radius: 10px;
                padding: 10px 14px;
                font-size: 14.5px;
                font-weight: 600;
                color: #1f2937 !important;
                line-height: 1.6;
                word-break: break-word;
                white-space: pre-line
            }

            .rv-empty {
                color: #9ca3af !important;
                font-weight: 500;
                font-style: italic
            }

            .rv-chip {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 6px 16px;
                border-radius: 50px;
                font-size: 13.5px;
                font-weight: 800;
                color: #fff !important
            }

            .rv-chip.anon {
                background: linear-gradient(135deg, var(--navy), var(--blue))
            }

            .rv-chip.non {
                background: linear-gradient(135deg, var(--green), #059669)
            }

            .rv-chip.kat {
                background: #fffbeb;
                color: #92400e !important;
                border: 1.5px solid var(--gold)
            }

            .rv-note {
                display: flex;
                gap: 10px;
                align-items: flex-start;
                padding: 12px 16px;
                border-radius: 12px;
                background: #ecfdf5;
                border: 1px solid #a7f3d0;
                color: #065f46 !important;
                font-size: 13px
            }

            @media(max-width:768px) {
                .rv-body {
                    grid-template-columns: 1fr
                }
            }

            .step-actions {
                display: flex;
                justify-content: space-between;
                gap: 12px;
                margin-top: 26px;
                padding-top: 20px;
                border-top: 1px dashed var(--line)
            }

            .anonim-warn {
                display: none;
                align-items: center;
                gap: 8px;
                margin-top: 12px;
                padding: 10px 14px;
                border-radius: 10px;
                background: #fef2f2;
                border: 1px solid #fecaca;
                color: var(--red2);
                font-size: 13px;
                font-weight: 700
            }

            .anonim-warn.show {
                display: flex
            }

            /* ===== Multi-terlapor ===== */
            .terlapor-row {
                position: relative;
                border: 1.5px solid var(--line);
                border-radius: 14px;
                padding: 16px 16px 4px;
                margin-bottom: 16px;
                background: #fafcff
            }

            .terlapor-row-head {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 6px
            }

            .terlapor-badge {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                font-size: 12.5px;
                font-weight: 800;
                color: var(--navy);
                background: #eef2ff;
                border: 1px solid #dbeafe;
                padding: 4px 12px;
                border-radius: 50px
            }

            .terlapor-remove {
                border: none;
                background: #fef2f2;
                color: var(--red);
                width: 30px;
                height: 30px;
                border-radius: 8px;
                cursor: pointer;
                font-size: 13px;
                transition: .2s
            }

            .terlapor-remove:hover {
                background: var(--red);
                color: #fff
            }

            /* ===== Bukti pendukung ===== */
            .bukti-drop {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 6px;
                text-align: center;
                padding: 32px 20px;
                border: 2px dashed var(--line);
                border-radius: 16px;
                background: #fafcff;
                cursor: pointer;
                transition: .25s
            }

            .bukti-drop:hover {
                border-color: var(--gold);
                background: #fffbeb
            }

            .bukti-drop i {
                font-size: 30px;
                color: var(--amber);
                margin-bottom: 4px
            }

            .bukti-drop strong {
                color: var(--navy);
                font-size: 15px
            }

            .bukti-drop span {
                font-size: 12.5px;
                color: var(--muted)
            }

            .bukti-list {
                display: flex;
                flex-direction: column;
                gap: 8px;
                margin-top: 14px
            }

            .bukti-empty {
                font-size: 13px;
                color: var(--muted);
                font-style: italic;
                text-align: center;
                margin: 4px 0
            }

            .bukti-item {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 10px 14px;
                border: 1px solid var(--line);
                border-radius: 12px;
                background: #fff
            }

            .bukti-item i {
                color: var(--blue);
                font-size: 18px;
                flex-shrink: 0
            }

            .bukti-name {
                flex: 1;
                font-size: 13.5px;
                font-weight: 600;
                color: #374151;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap
            }

            .bukti-size {
                font-size: 12px;
                color: var(--muted);
                flex-shrink: 0
            }

            .bukti-remove {
                border: none;
                background: #fef2f2;
                color: var(--red);
                width: 26px;
                height: 26px;
                border-radius: 7px;
                cursor: pointer;
                font-size: 12px;
                flex-shrink: 0;
                transition: .2s
            }

            .bukti-remove:hover {
                background: var(--red);
                color: #fff
            }

            .rv-terlapor-item {
                padding: 10px 0;
                border-bottom: 1px dashed var(--line)
            }

            .rv-terlapor-item:last-child {
                border-bottom: none;
                padding-bottom: 0
            }

            .rv-terlapor-head {
                font-size: 14px;
                font-weight: 700;
                color: var(--navy);
                display: flex;
                align-items: center;
                gap: 8px
            }

            .rv-terlapor-head i {
                color: var(--amber)
            }

            .rv-terlapor-sub {
                font-size: 13px;
                color: #555;
                margin-top: 2px;
                padding-left: 22px
            }

            .rv-bukti-list {
                display: flex;
                flex-wrap: wrap;
                gap: 8px
            }

            .rv-bukti-chip {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 6px 12px;
                border-radius: 50px;
                background: #eff6ff;
                border: 1px solid #dbeafe;
                color: var(--navy);
                font-size: 12.5px;
                font-weight: 600
            }

            .btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                padding: 13px 30px;
                background: linear-gradient(135deg, var(--red) 0%, var(--gold) 100%);
                color: #fff;
                text-decoration: none;
                border-radius: 50px;
                font-weight: 700;
                border: none;
                cursor: pointer;
                font-size: 15px;
                font-family: inherit;
                transition: .25s
            }

            .btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 20px rgba(220, 53, 69, .35)
            }

            .btn-outline {
                background: #fff;
                color: var(--navy);
                border: 2px solid var(--navy)
            }

            .btn-outline:hover {
                box-shadow: 0 8px 20px rgba(30, 60, 114, .2)
            }

            .btn[hidden] {
                display: none
            }

            .alert-success-token {
                background: #ecfdf5;
                border-left: 5px solid var(--green);
                border-radius: 12px;
                padding: 20px 24px;
                margin-bottom: 24px
            }

            .alert-success-token p {
                color: #065f46;
                margin-bottom: 10px;
                font-size: 14.5px
            }

            .alert-error {
                background: #fef2f2;
                border-left-color: var(--red)
            }

            .alert-error p,
            .alert-error ul {
                color: #991b1b
            }

            .token-box {
                display: flex;
                align-items: center;
                gap: 12px;
                flex-wrap: wrap
            }

            .token-box code {
                background: #fff;
                border: 1.5px dashed var(--green);
                padding: 10px 16px;
                border-radius: 8px;
                font-size: 17px;
                font-weight: 800;
                color: #065f46;
                word-break: break-all;
                user-select: all
            }

            .copy-btn {
                padding: 9px 16px;
                border-radius: 8px;
                border: 1.5px solid var(--green);
                background: #fff;
                color: var(--green);
                font-weight: 700;
                cursor: pointer;
                font-size: 13px;
                font-family: inherit;
                transition: .2s
            }

            .copy-btn:hover {
                background: var(--green);
                color: #fff
            }

            /* ===== Lacak ===== */
            .lacak-wrap {
                max-width: 640px;
                margin: 0 auto
            }

            .lacak-hero {
                text-align: center;
                margin-bottom: 22px
            }

            .lacak-hero .ic {
                width: 64px;
                height: 64px;
                border-radius: 20px;
                margin: 0 auto 12px;
                background: linear-gradient(135deg, var(--navy), var(--blue));
                color: #fff;
                font-size: 26px;
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 10px 24px rgba(30, 60, 114, .3)
            }

            .lacak-input-row {
                display: flex;
                gap: 10px;
                padding: 8px;
                border: 2px solid var(--line);
                border-radius: 60px;
                transition: .2s
            }

            .lacak-input-row:focus-within {
                border-color: var(--blue);
                box-shadow: 0 0 0 4px rgba(42, 82, 152, .12)
            }

            .lacak-input-row input {
                flex: 1;
                min-width: 0;
                border: none;
                outline: none;
                font-size: 15px;
                font-family: inherit;
                padding: 0 14px;
                background: transparent
            }

            .lacak-input-row .btn {
                padding: 12px 24px
            }

            .lacak-hint {
                text-align: center;
                font-size: 13px;
                color: var(--muted);
                margin-top: 12px
            }

            .lacak-hint button {
                border: none;
                background: var(--bg);
                color: var(--navy);
                padding: 3px 10px;
                border-radius: 50px;
                font-family: inherit;
                font-size: 12.5px;
                font-weight: 700;
                cursor: pointer
            }

            .lacak-result {
                margin-top: 26px;
                display: none
            }

            .lacak-result.show {
                display: block;
                animation: tabIn .4s ease
            }

            .res-card {
                border: 1px solid var(--line);
                border-radius: 16px;
                padding: 22px;
                background: #f8fafc
            }

            .status-badge {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 7px 16px;
                border-radius: 50px;
                font-size: 13.5px;
                font-weight: 800;
                color: #fff;
                margin-bottom: 14px
            }

            .status-diajukan {
                background: #6b7280
            }

            .status-diterima {
                background: var(--blue)
            }

            .status-dalam_antrian {
                background: var(--amber)
            }

            .status-diproses {
                background: var(--gold);
                color: var(--navy)
            }

            .status-ditolak {
                background: var(--red)
            }

            .status-selesai {
                background: var(--green)
            }

            .res-meta {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
                gap: 12px;
                margin-bottom: 18px
            }

            .res-meta div {
                background: #fff;
                border: 1px solid var(--line);
                border-radius: 10px;
                padding: 10px 14px;
                font-size: 13.5px
            }

            .res-meta small {
                display: block;
                color: var(--muted);
                font-size: 11.5px
            }

            .res-meta strong {
                color: var(--navy);
                word-break: break-word
            }

            .timeline {
                list-style: none;
                position: relative;
                padding-left: 6px
            }

            .timeline li {
                position: relative;
                padding: 0 0 18px 40px;
                font-size: 14px;
                color: var(--muted)
            }

            .timeline li::before {
                content: '';
                position: absolute;
                left: 13px;
                top: 26px;
                bottom: -2px;
                width: 3px;
                background: var(--line)
            }

            .timeline li:last-child {
                padding-bottom: 0
            }

            .timeline li:last-child::before {
                display: none
            }

            .timeline .tl-dot {
                position: absolute;
                left: 0;
                top: 0;
                width: 28px;
                height: 28px;
                border-radius: 50%;
                background: #fff;
                border: 2px solid var(--line);
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 11px
            }

            .timeline li strong {
                display: block;
                color: #9ca3af
            }

            .timeline li.done::before {
                background: var(--green)
            }

            .timeline li.done .tl-dot {
                background: var(--green);
                border-color: var(--green);
                color: #fff
            }

            .timeline li.done strong {
                color: var(--navy)
            }

            .timeline li.now .tl-dot {
                background: linear-gradient(135deg, var(--red), var(--gold));
                border-color: transparent;
                color: #fff;
                animation: glow 1.8s ease-in-out infinite
            }

            @keyframes glow {

                0%,
                100% {
                    box-shadow: 0 0 0 4px rgba(220, 53, 69, .22)
                }

                50% {
                    box-shadow: 0 0 0 10px rgba(220, 53, 69, .08)
                }
            }

            .timeline li.now strong {
                color: var(--navy)
            }

            .timeline li.bad .tl-dot {
                background: var(--red);
                border-color: var(--red);
                color: #fff
            }

            .note-box {
                margin-top: 16px;
                padding: 14px 16px;
                border-radius: 10px;
                background: #fffbeb;
                border-left: 4px solid var(--gold);
                font-size: 13.5px;
                color: #78350f
            }

            .res-error {
                display: flex;
                gap: 12px;
                align-items: center;
                padding: 16px 18px;
                border-radius: 12px;
                background: #fef2f2;
                color: #991b1b;
                font-size: 14px
            }

            .spin {
                animation: spin .8s linear infinite
            }

            @keyframes spin {
                to {
                    transform: rotate(360deg)
                }
            }

            .reveal {
                opacity: 0;
                transform: translateY(24px);
                transition: opacity .7s ease, transform .7s ease
            }

            .reveal.in {
                opacity: 1;
                transform: none
            }

            .toast {
                position: fixed;
                left: 50%;
                bottom: 26px;
                transform: translate(-50%, 30px);
                background: var(--navy);
                color: #fff;
                padding: 12px 20px;
                border-radius: 50px;
                font-size: 14px;
                font-weight: 600;
                opacity: 0;
                pointer-events: none;
                transition: .35s;
                z-index: 100000;
                box-shadow: 0 10px 30px rgba(0, 0, 0, .3)
            }

            .toast.show {
                opacity: 1;
                transform: translate(-50%, 0)
            }

            /* ===== Hubungi Kami ===== */
            .contact-hero {
                position: relative;
                isolation: isolate;
                overflow: hidden;
                padding: 58px 0;
                background: #0f2447;
                color: #fff;
                text-align: left
            }

            .contact-hero .cbg {
                position: absolute;
                left: 0;
                right: 0;
                top: -22%;
                bottom: -22%;
                z-index: -2;
                background: var(--bg-img) center/cover no-repeat;
                filter: saturate(.85) brightness(.95);
                transform: translate3d(0, 0, 0) scale(1.1);
                will-change: transform
            }

            .contact-hero::before {
                content: '';
                position: absolute;
                inset: 0;
                z-index: -1;
                background: linear-gradient(90deg, rgba(15, 36, 71, .65), rgba(120, 20, 20, .35) 60%, rgba(15, 36, 71, .6))
            }

            .contact-hero .ch-wrap {
                display: grid;
                grid-template-columns: minmax(180px, 1fr) 2.2fr;
                align-items: center;
                gap: 32px;
                max-width: 1000px;
                margin: 0 auto
            }

            .contact-hero h2 {
                margin: 0;
                font-size: clamp(28px, 3.4vw, 40px);
                line-height: 1.15;
                font-style: italic;
                font-weight: 800;
                text-shadow: 0 4px 18px rgba(0, 0, 0, .5)
            }

            .glass-actions {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 14px
            }

            .glass-btn {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 12px;
                padding: 14px 20px;
                border-radius: 16px;
                border: 1.5px solid rgba(255, 255, 255, .6);
                background: rgba(255, 255, 255, .08);
                backdrop-filter: blur(6px);
                color: #fff;
                font-family: inherit;
                font-weight: 700;
                font-size: 15px;
                text-decoration: none;
                cursor: pointer;
                transition: .3s
            }

            .glass-btn:hover {
                background: linear-gradient(135deg, var(--red), var(--gold));
                border-color: transparent;
                color: #fff;
                transform: translateY(-4px);
                box-shadow: 0 14px 30px rgba(0, 0, 0, .35)
            }

            @media(max-width:768px) {
                .contact-hero {
                    padding: 44px 0;
                    text-align: center
                }

                .contact-hero .ch-wrap {
                    grid-template-columns: 1fr;
                    gap: 20px
                }

                .glass-actions {
                    grid-template-columns: 1fr
                }
            }

            /* ===== Responsive umum ===== */
            @media(max-width:768px) {
                .wbs-tabs {
                    max-width: none;
                    margin: 26px 12px 34px
                }

                .anon-toggle,
                .form-grid {
                    grid-template-columns: 1fr
                }

                .st-dot {
                    width: 52px
                }

                .st-dot span {
                    font-size: 10.5px
                }

                .step-actions .btn {
                    flex: 1;
                    padding: 13px 14px
                }

                .lacak-input-row {
                    flex-direction: column;
                    border-radius: 18px;
                    padding: 10px
                }

                .lacak-input-row input {
                    padding: 10px 8px
                }

                .backsound-toggle {
                    bottom: 16px;
                    left: 16px
                }
            }

            @media(prefers-reduced-motion:reduce) {

                *,
                *::before,
                *::after {
                    animation: none !important;
                    transition: none !important
                }

                html {
                    scroll-behavior: auto
                }

                .reveal {
                    opacity: 1 !important;
                    transform: none !important
                }
            }

            /* ===== Tombol header: Unduh Formulir & Bantuan/Kontak ===== */
            .main-nav .nav-link.nav-download,
            .main-nav .nav-link.nav-kontak {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                margin-left: 10px;
                padding: 9px 18px;
                border-radius: 999px;
                font-size: 0.88rem;
                font-weight: 600;
                letter-spacing: 0.2px;
                white-space: nowrap;
                /* mencegah teks turun ke baris kedua */
                border: 1.5px solid transparent;
                box-shadow: none;
                transition: transform .25s ease, box-shadow .25s ease,
                    background .25s ease, color .25s ease, border-color .25s ease;
            }

            .main-nav .nav-link.nav-download i,
            .main-nav .nav-link.nav-kontak i {
                font-size: 0.85em;
                transition: transform .25s ease;
            }

            /* Unduh Formulir: aksen utama (gradien oranye) */
            .main-nav .nav-link.nav-download {
                background: linear-gradient(135deg, #ea5a0c, #f59e0b);
                color: #fff !important;
                box-shadow: 0 4px 14px rgba(234, 90, 12, .28);
            }

            .main-nav .nav-link.nav-download:hover {
                background: linear-gradient(135deg, #ea5a0c, #f59e0b);
                color: #fff !important;
                transform: translateY(-2px);
                box-shadow: 0 8px 20px rgba(234, 90, 12, .38);
            }

            .main-nav .nav-link.nav-download:hover i {
                transform: translateY(2px);
                /* ikon download "turun" saat hover */
            }

            /* Bantuan/Kontak: kaca transparan + garis tipis */
            .main-nav .nav-link.nav-kontak {
                background: rgba(255, 255, 255, .12);
                -webkit-backdrop-filter: blur(8px);
                backdrop-filter: blur(8px);
                border-color: rgba(255, 255, 255, .55);
                color: #fff !important;
            }

            .main-nav .nav-link.nav-kontak:hover {
                background: #fff;
                border-color: #fff;
                color: #b45309 !important;
                transform: translateY(-2px);
                box-shadow: 0 8px 20px rgba(0, 0, 0, .15);
            }

            .main-nav .nav-link.nav-kontak:hover i {
                transform: rotate(-15deg);
                /* ikon telepon sedikit miring */
            }

            /* Saat header sudah putih setelah scroll */
            .main-header.scrolled .main-nav .nav-link.nav-kontak {
                background: transparent;
                border-color: rgba(30, 60, 114, .35);
                color: #1e3c72 !important;
            }

            .main-header.scrolled .main-nav .nav-link.nav-kontak:hover {
                background: #1e3c72;
                border-color: #1e3c72;
                color: #fff !important;
            }

            /* Layar sedang: perkecil sedikit biar tidak sesak */
            @media (max-width: 1200px) {

                .main-nav .nav-link.nav-download,
                .main-nav .nav-link.nav-kontak {
                    padding: 8px 14px;
                    font-size: 0.82rem;
                }
            }

            /* Menu mobile: tombol penuh selebar menu */
            .mobile-nav .nav-download,
            .mobile-nav .nav-kontak {
                margin: 6px 0 0;
                justify-content: center;
                white-space: nowrap;
            }

            /* ===== Header: tata letak ringkas ===== */
            .main-header .container {
                max-width: 100%;
                padding-left: 28px;
                padding-right: 28px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 16px;
            }

            .main-nav {
                display: flex;
                align-items: center;
                flex-wrap: nowrap;
                gap: 4px;
                min-width: 0;
            }

            .main-nav .nav-link {
                padding: 8px 12px;
                font-size: 0.9rem;
                white-space: nowrap;
            }

            /* ===== Tombol Unduh Formulir & Bantuan/Kontak ===== */
            .main-nav .nav-link.nav-download,
            .main-nav .nav-link.nav-kontak {
                display: inline-flex;
                align-items: center;
                gap: 7px;
                margin-left: 6px;
                padding: 8px 16px;
                border-radius: 999px;
                font-size: 0.86rem;
                font-weight: 600;
                white-space: nowrap;
                border: 1.5px solid transparent;
                transition: transform .25s ease, box-shadow .25s ease, filter .25s ease,
                    background-color .25s ease, color .25s ease, border-color .25s ease;
            }

            /* matikan garis bawah / latar putih bawaan .nav-link */
            .main-nav .nav-link.nav-download::after,
            .main-nav .nav-link.nav-kontak::after,
            .main-nav .nav-link.nav-download::before,
            .main-nav .nav-link.nav-kontak::before {
                display: none !important;
                content: none !important;
            }

            /* Unduh Formulir (oranye) */
            .main-nav .nav-link.nav-download,
            .main-nav .nav-link.nav-download:hover,
            .main-nav .nav-link.nav-download:focus,
            .main-nav .nav-link.nav-download:active {
                background: linear-gradient(135deg, #ea5a0c, #f59e0b) !important;
                color: #fff !important;
                box-shadow: 0 4px 14px rgba(234, 90, 12, .30) !important;
            }

            .main-nav .nav-link.nav-download:hover {
                transform: translateY(-2px);
                filter: brightness(1.08);
                box-shadow: 0 8px 20px rgba(234, 90, 12, .40) !important;
            }

            /* Bantuan/Kontak (kaca transparan) */
            .main-nav .nav-link.nav-kontak {
                background: rgba(255, 255, 255, .14) !important;
                -webkit-backdrop-filter: blur(8px);
                backdrop-filter: blur(8px);
                border-color: rgba(255, 255, 255, .6);
                color: #fff !important;
                box-shadow: none !important;
            }

            .main-nav .nav-link.nav-kontak:hover,
            .main-nav .nav-link.nav-kontak:focus {
                background: #fff !important;
                border-color: #fff;
                color: #b45309 !important;
                transform: translateY(-2px);
                box-shadow: 0 8px 20px rgba(0, 0, 0, .18) !important;
            }

            /* Header putih setelah scroll */
            .main-header.scrolled .main-nav .nav-link.nav-kontak {
                background: transparent !important;
                border-color: rgba(30, 60, 114, .4);
                color: #1e3c72 !important;
            }

            .main-header.scrolled .main-nav .nav-link.nav-kontak:hover {
                background: #1e3c72 !important;
                border-color: #1e3c72;
                color: #fff !important;
            }

            /* Layar menengah: lebih rapat supaya tidak terpotong */
            @media (max-width: 1400px) {
                .main-nav .nav-link {
                    padding: 7px 9px;
                    font-size: 0.85rem;
                }

                .main-nav .nav-link.nav-download,
                .main-nav .nav-link.nav-kontak {
                    padding: 7px 13px;
                    font-size: 0.8rem;
                    margin-left: 4px;
                }

                .logo-secondary {
                    height: 38px;
                }
            }

            @media (max-width: 1200px) {
                .main-nav .nav-link {
                    padding: 6px 7px;
                    font-size: 0.8rem;
                }

                .main-nav .nav-link.nav-kontak span {
                    display: none;
                }

                /* tinggal ikon bila sempit */
            }

            /* Menu mobile */
            .mobile-nav .nav-download,
            .mobile-nav .nav-kontak {
                margin: 6px 0 0;
                justify-content: center;
            }
        </style>
    </head>

    <body>
        <div id="pageProgress"></div>
        <audio id="backsound"></audio>
        <button id="toggleSound" class="backsound-toggle" aria-label="Toggle Backsound"><i
                class="fas fa-volume-mute"></i></button>

        <div id="loader-wrapper">
            <div class="logo-container"><img src="{{ asset('image/logodapenbrk.png') }}" alt="Logo Dana Pensiun"
                    class="pulsing-logo"></div>
        </div>

        <header class="main-header" id="mainHeader">
            <div class="container">
                <div class="logo-section">
                    <a href="{{ url('/') }}" class="logo">
                        <img src="{{ asset('image/logodanapensiun.png') }}" alt="Logo Dana Pensiun" class="logo-secondary">
                        <img src="{{ asset('image/logo.png') }}" alt="Logo">
                    </a>
                </div>
                <nav class="main-nav">
                    <a href="{{ url('/') }}" class="nav-link">Beranda</a>
                    <a href="{{ url('/profile') }}" class="nav-link">Profil</a>
                    <a href="{{ route('Galeri') }}" class="nav-link">Galeri</a>
                    <a href="{{ url('/kepesertaan') }}" class="nav-link">Kepesertaan</a>
                    <a href="{{ url('/warta') }}" class="nav-link">Warta</a>
                    <a href="{{ route('wbs.index') }}"
                        class="nav-link {{ request()->routeIs('wbs.*') ? 'active' : '' }}">WBS</a>
                    <a href="{{ route('formulir') }}" class="nav-link nav-download">
                        <i class="fas fa-download"></i> Unduh Formulir
                    </a>
                    <a href="{{ route('Pengaduan') }}" class="nav-link nav-kontak">
                        <i class="fas fa-phone-alt"></i> Bantuan/Kontak
                    </a>
                </nav>

                <div class="mobile-nav" id="mobileNav">
                    <a href="{{ url('/') }}" class="nav-link">Beranda</a>
                    <a href="{{ url('/profile') }}" class="nav-link">Profil</a>
                    <a href="{{ route('Galeri') }}" class="nav-link">Galeri</a>
                    <a href="{{ url('/kepesertaan') }}" class="nav-link">Kepesertaan</a>
                    <a href="{{ url('/warta') }}" class="nav-link">Warta</a>
                    <a href="{{ route('wbs.index') }}"
                        class="nav-link {{ request()->routeIs('wbs.*') ? 'active' : '' }}">WBS</a>
                    <a href="{{ route('formulir') }}" class="nav-link nav-download">
                        <i class="fas fa-download"></i> Unduh Formulir
                    </a>
                    <a href="{{ route('Pengaduan') }}" class="nav-link nav-kontak">
                        <i class="fas fa-phone-alt"></i> Bantuan/Kontak
                    </a>
                </div>
                <div class="header-actions"><button class="mobile-menu-btn"><i class="fas fa-bars"></i></button></div>
            </div>
        </header>

        <div id="home" class="wbs-main">

            <div class="hero-slider">
                <div class="slide active" style="background-image:url('{{ asset('image/flyerwbs.png') }}');">
                    <div class="slide-content">
                        <h1>Jaminan Masa Depan<br>Yang Cerah</h1>
                        <p>Dana Pensiun Bank Riau Kepri memberikan perlindungan finansial untuk hari tua Anda dengan
                            pengelolaan profesional dan transparan.</p>
                    </div>
                </div>
                <div class="slide" style="background-image:url('{{ asset('image/flyerwbs1.png') }}');">
                    <div class="slide-content">
                        <h1>Investasi Terpercaya<br>Untuk Masa Pensiun</h1>
                        <p>Pengelolaan dana pensiun yang amanah dan profesional dengan hasil investasi optimal untuk
                            kesejahteraan peserta.</p>
                    </div>
                </div>
                <div class="slide" style="background-image:url('{{ asset('image/flyerwbs2.png') }}');">
                    <div class="slide-content">
                        <h1>Layanan Prima<br>Untuk Peserta</h1>
                        <p>Tim ahli kami siap melayani kebutuhan kepesertaan Anda dengan profesional dan responsif.</p>
                    </div>
                </div>
                <div class="slider-dots">
                    <span class="dot active" onclick="changeSlide(0)"></span>
                    <span class="dot" onclick="changeSlide(1)"></span>
                    <span class="dot" onclick="changeSlide(2)"></span>
                </div>
            </div>

            <section class="quick-links">
                <div class="container">
                    <div class="wbs-card">

                        <div class="wbs-tabs" role="tablist">
                            <div class="wbs-tab-bg" id="tabBg"></div>
                            <button type="button" class="wbs-tab active" data-tab="informasi"
                                onclick="openTab('informasi')"><i class="fas fa-circle-info"></i> Informasi</button>
                            <button type="button" class="wbs-tab" data-tab="pelaporan"
                                onclick="openTab('pelaporan')"><i class="fas fa-pen-to-square"></i> Lapor</button>
                            <button type="button" class="wbs-tab" data-tab="lacak" onclick="openTab('lacak')"><i
                                    class="fas fa-magnifying-glass-location"></i> Lacak</button>
                        </div>

                        {{-- ===== TAB: INFORMASI ===== --}}
                        <div id="informasi" class="tab-content active">
                            <h2 class="h-title">Layanan Whistleblowing System</h2>
                            <p class="h-sub">Laporkan dugaan pelanggaran secara aman dan rahasia</p>
                            <div class="pill-row">
                                <span><i class="fas fa-user-secret"></i> Bisa Anonim</span>
                                <span><i class="fas fa-shield-halved"></i> Pelapor Dilindungi</span>
                                <span><i class="fas fa-ticket"></i> Lacak dengan Tiket</span>
                                <span><i class="fas fa-user-tie"></i> Ditangani Tim Anti Fraud</span>
                            </div>

                            <div class="quote-box reveal">
                                Whistleblowing System (pengaduan pelanggaran) merupakan sarana komunikasi bagi pihak
                                internal dan pihak eksternal Dapen Bank Riau Kepri untuk melaporkan tindakan fraud atau
                                pelanggaran yang dilakukan oleh pelaku di lingkungan internal Dapen Bank Riau Kepri.
                                Pelaporan harus didasari itikad baik dan bukti yang dapat dipertanggungjawabkan, bukan
                                merupakan suatu keluhan pribadi ataupun didasari kehendak buruk/fitnah.
                                <br><br>
                                <small style="color:#6b7280;">Referensi: POJK 12 Tahun 2024 tentang Penerapan Strategi Anti
                                    Fraud Bagi Lembaga Jasa Keuangan.</small>
                            </div>

                            <h3 class="block-title reveal">Kategori Pengaduan <span
                                    class="spy-count">{{ count($kategoriPengaduan) }} kategori</span></h3>
                            <div class="scroll-hint"><i class="fas fa-angles-down"></i>
                            </div>
                            <div class="spy sm" id="spyKategori">
                                <div class="spy-rail"><i class="spy-fill"></i></div>
                                @foreach ($kategoriPengaduan as $nama => $deskripsi)
                                    <div class="spy-item">
                                        <div class="spy-dot">{{ $loop->iteration }}</div>
                                        <div class="spy-card">
                                            <h4>{{ $nama }}</h4>
                                            <p>{{ $deskripsi }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <h3 class="block-title reveal">Jaminan Kerahasiaan</h3>
                            <div class="safe-grid reveal">
                                <div class="safe-item"><i class="fas fa-user-shield"></i>
                                    <div>Sistem ini menjamin kerahasiaan Anda, baik identitas pribadi maupun substansi
                                        laporan yang disampaikan.</div>
                                </div>
                                <div class="safe-item"><i class="fas fa-id-card"></i>
                                    <div>Pelapor dapat menyampaikan identitas pribadi, sepanjang laporan yang disampaikan
                                        jelas dan benar.</div>
                                </div>
                                <div class="safe-item"><i class="fas fa-hand-holding-heart"></i>
                                    <div>Dana Pensiun Bank Riau Kepri memberikan perlindungan dari perlakuan yang merugikan
                                        pelapor, seperti intimidasi, pelecehan, atau diskriminasi dalam segala bentuk.</div>
                                </div>
                            </div>

                            {{-- =====================================================================
                                 PROSEDUR PELAPORAN WBS — PREMIUM CORPORATE ZIGZAG TIMELINE
                                 Aset dicari lebih dulu di public/image/wbs/. Jika file tidak ada,
                                 otomatis memakai ikon Font Awesome (tidak ada path yang diasumsikan).
                                 ===================================================================== --}}
                            @php
                                // Mengembalikan URL asset() untuk file pertama yang benar-benar ada, atau null.
                                $asset = function (array $candidates) {
                                    foreach ($candidates as $rel) {
                                        if (file_exists(public_path($rel))) {
                                            return asset($rel);
                                        }
                                    }
                                    return null;
                                };

                                $wbsBackground = $asset([
                                    'image/wbs/background-dapenbrk.png',
                                    'image/background-dapenbrk.png',
                                ]);

                                $prosedur = [
                                    [
                                        'img' => ['image/step-01-report-submission.png'],
                                        'fa' => 'fa-envelope-circle-check',
                                        'title' => 'Penyampaian Laporan oleh Pelapor',
                                        'desc' =>
                                            'Pelapor (karyawan/eksternal) mengirim pengaduan melalui kanal resmi WBS.',
                                        'chips' => [
                                            [
                                                ['image/wbs/icon-email.png', 'image/ic-email.png'],
                                                'Email',
                                                'fa-envelope',
                                            ],
                                            [
                                                ['image/wbs/icon-online-form.png', 'image/ic-formulir.png'],
                                                'Formulir Online',
                                                'fa-file-lines',
                                            ],
                                            [
                                                ['image/wbs/icon-hotline.png', 'image/ic-hotline.png'],
                                                'Hotline',
                                                'fa-phone',
                                            ],
                                        ],
                                    ],
                                    [
                                        'img' => ['image/step-02-report-registration.png'],
                                        'fa' => 'fa-clipboard-list',
                                        'title' => 'Penerimaan & Registrasi Laporan',
                                        'desc' =>
                                            'Tim Pengelola WBS/Tim Anti Fraud mencatat dan meregistrasi laporan, lalu menerbitkan nomor tiket untuk pelapor.',
                                        'chips' => [
                                            [
                                                ['image/wbs/icon-ticket.png', 'image/ic-kode.png'],
                                                'Nomor Tiket Pengaduan',
                                                'fa-ticket',
                                            ],
                                        ],
                                    ],
                                    [
                                        'img' => ['image/step-03-initial-verification.png'],
                                        'fa' => 'fa-magnifying-glass-chart',
                                        'title' => 'Verifikasi Awal & Penelaahan',
                                        'desc' =>
                                            'Evaluasi bukti dan indikasi pelanggaran. Tentukan kelayakan laporan.',
                                        'chips' => [
                                            [
                                                ['image/wbs/icon-document-check.png', 'image/ic-cek.png'],
                                                'Cek Kelengkapan Data',
                                                'fa-clipboard-check',
                                            ],
                                        ],
                                        'branch' => true,
                                    ],
                                    [
                                        'img' => ['image/step-04-special-investigation.png'],
                                        'fa' => 'fa-user-secret',
                                        'title' => 'Audit Investigasi Khusus',
                                        'desc' =>
                                            'Penugasan tim investigasi independen: pemeriksaan mendalam dan pengumpulan bukti.',
                                        'chips' => [
                                            [
                                                ['image/wbs/icon-witnesses.png', 'image/ic-wawancara.png'],
                                                'Wawancara Saksi',
                                                'fa-users',
                                            ],
                                            [
                                                ['image/wbs/icon-document-analysis.png', 'image/ic-dokumen.png'],
                                                'Analisis Dokumen',
                                                'fa-file-circle-check',
                                            ],
                                        ],
                                    ],
                                    [
                                        'img' => ['image/step-05-results-followup.png'],
                                        'fa' => 'fa-gavel',
                                        'title' => 'Pelaporan Hasil & Tindak Lanjut',
                                        'desc' =>
                                            'LHI dan rekomendasi sanksi disampaikan kepada Pengurus dan Dewan Pengawas. Keputusan, eksekusi sanksi, dan pelaporan insiden ke OJK (POJK 12/2024).',
                                        'chips' => [
                                            [
                                                ['image/wbs/icon-justice-scales.png', 'image/ic-sanksi.png'],
                                                'Sanksi Disiplin',
                                                'fa-scale-balanced',
                                            ],
                                            [
                                                ['image/wbs/icon-gavel.png', 'image/ic-hukum.png'],
                                                'Pelaporan Hukum',
                                                'fa-gavel',
                                            ],
                                            [
                                                ['image/wbs/icon-settings.png', 'image/ic-sistem.png'],
                                                'Perbaikan Sistem',
                                                'fa-gear',
                                            ],
                                        ],
                                    ],
                                ];
                            @endphp

                            <section class="wbs-process" id="wbsProcess" aria-labelledby="wbsProcessTitle"
                                @if ($wbsBackground) style="--wbs-bg:url('{{ $wbsBackground }}')" @endif>

                                <div class="wbs-process-head">
                                    <h3 class="wbs-process-title" id="wbsProcessTitle">Prosedur Pelaporan WBS</h3>
                                    <p class="wbs-process-sub">Mekanisme pelaporan fraud &amp; pelanggaran yang aman
                                        &amp; terpercaya</p>
                                </div>

                                <div class="wbs-zigzag" id="wbsZigzag">
                                    <svg class="wbs-connector" id="wbsConnector" aria-hidden="true"
                                        focusable="false"></svg>
                                    <span class="wbs-yes-label" id="wbsYesLabel" aria-hidden="true"><i
                                            class="fas fa-check"></i> YA</span>

                                    <ol class="wbs-steps">
                                        @foreach ($prosedur as $i => $p)
                                            @php $illus = $asset($p['img']); @endphp
                                            <li class="wbs-step" data-wbs-step="{{ $i }}"
                                                style="--i:{{ $i }}">
                                                <article class="wbs-step-card">
                                                    <span class="wbs-step-number"
                                                        aria-hidden="true">{{ sprintf('%02d', $i + 1) }}</span>

                                                    <div class="wbs-step-media {{ $illus ? 'has-img' : '' }}">
                                                        @if ($illus)
                                                            <img src="{{ $illus }}"
                                                                alt="Ilustrasi {{ $p['title'] }}" loading="lazy"
                                                                draggable="false">
                                                        @else
                                                            <i class="fas {{ $p['fa'] }}" aria-hidden="true"></i>
                                                        @endif
                                                    </div>

                                                    <h4 class="wbs-step-title"><span class="wbs-sr">Tahap
                                                            {{ $i + 1 }}: </span>{{ $p['title'] }}</h4>
                                                    <p class="wbs-step-desc">{{ $p['desc'] }}</p>

                                                    <ul class="wbs-step-chips" style="--n:{{ count($p['chips']) }}"
                                                        data-count="{{ count($p['chips']) }}">
                                                        @foreach ($p['chips'] as $c)
                                                            @php $chipImg = $asset($c[0]); @endphp
                                                            <li class="wbs-chip">
                                                                <span class="wbs-chip-icon">
                                                                    @if ($chipImg)
                                                                        <img src="{{ $chipImg }}" alt=""
                                                                            loading="lazy" draggable="false">
                                                                    @else
                                                                        <i class="fas {{ $c[2] }}"
                                                                            aria-hidden="true"></i>
                                                                    @endif
                                                                </span>
                                                                <span>{{ $c[1] }}</span>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </article>

                                                @if (!empty($p['branch']))
                                                    <div class="wbs-decision" role="group"
                                                        aria-label="Percabangan keputusan tahap 03: ya atau tidak">
                                                        <div class="wbs-branch wbs-branch-yes">
                                                            <span class="wbs-pill wbs-pill-yes"><i class="fas fa-check"
                                                                    aria-hidden="true"></i> YA</span>
                                                            <span>Laporan dinyatakan layak dan dilanjutkan ke tahap Audit
                                                                Investigasi Khusus.</span>
                                                        </div>
                                                        <div class="wbs-branch wbs-branch-no">
                                                            <span class="wbs-pill wbs-pill-no"><i class="fas fa-xmark"
                                                                    aria-hidden="true"></i> TIDAK</span>
                                                            <div class="wbs-reject">
                                                                <i class="fas fa-circle-xmark wbs-reject-icon"
                                                                    aria-hidden="true"></i>
                                                                <div>
                                                                    <strong>Ditolak / Diarsipkan</strong>
                                                                    Laporan ditolak atau diarsipkan karena tidak layak,
                                                                    bukan fraud, atau kurang bukti. Notifikasi dikirim
                                                                    kepada pelapor.
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ol>
                                </div>

                                <ul class="wbs-trust-indicators reveal" aria-label="Jaminan pelapor">
                                    <li><span class="wbs-trust-icon"><i class="fas fa-user-shield"
                                                aria-hidden="true"></i></span> Identitas Pelapor Terjamin</li>
                                    <li><span class="wbs-trust-icon"><i class="fas fa-shield-halved"
                                                aria-hidden="true"></i></span> Pelapor Dilindungi</li>
                                    <li><span class="wbs-trust-icon"><i class="fas fa-handshake"
                                                aria-hidden="true"></i></span> Tanpa Balas Dendam</li>
                                </ul>
                            </section>

                            <h3 class="block-title reveal">Contact Person</h3>
                            <div class="contact-grid reveal">
                                <a class="contact-card" href="mailto:wbsdapenbrk@gmail.com">
                                    <div class="ic"><i class="fas fa-envelope"></i></div>
                                    <div><small>Email</small><strong>wbsdapenbrk@gmail.com</strong></div>
                                </a>
                                <a class="contact-card" href="https://wa.me/628137964058" target="_blank"
                                    rel="noopener">
                                    <div class="ic"><i class="fab fa-whatsapp"></i></div>
                                    <div><small>WhatsApp</small><strong>0813-7964-058</strong></div>
                                </a>
                            </div>

                            <div style="text-align:center;margin-top:34px;">
                                <button type="button" class="btn" onclick="goTab('pelaporan')"><i
                                        class="fas fa-paper-plane"></i> Buat Laporan Sekarang</button>
                            </div>
                        </div>

                        {{-- ===== TAB: PELAPORAN ===== --}}
                        <div id="pelaporan" class="tab-content">
                            @if (session('success_token'))
                                <div class="alert-success-token">
                                    <p><strong>Laporan berhasil dikirim.</strong> Simpan nomor tiket berikut untuk melacak
                                        status laporan Anda:</p>
                                    <div class="token-box">
                                        <code id="tokenValue">{{ session('success_token') }}</code>
                                        <button type="button" class="copy-btn" onclick="copyToken()"><i
                                                class="fas fa-copy"></i> Salin Token</button>
                                    </div>
                                </div>
                            @endif
                            @if ($errors->any())
                                <div class="alert-success-token alert-error">
                                    <p><strong>Terdapat kesalahan pada form:</strong></p>
                                    <ul style="padding-left:18px;font-size:13.5px;">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <h2 class="h-title">Buat Laporan</h2>
                            <p class="h-sub">Isi laporan per langkah. Hanya butuh beberapa menit.</p>
                            <div class="stepper" id="stepper"></div>

                            <form action="{{ route('wbs.store') }}" method="POST" id="formPelaporan"
                                enctype="multipart/form-data" novalidate>
                                @csrf

                                <div class="step" data-key="anonim" data-label="Status">
                                    <div class="step-head">
                                        <h3>Bagaimana Anda ingin melapor?</h3>
                                        <p>Pilih apakah identitas Anda ingin dicantumkan atau dirahasiakan.</p>
                                    </div>
                                    <div class="anon-toggle">
                                        <label class="anon-option" id="optAnonim">
                                            <input type="radio" name="is_anonim" value="1"
                                                onchange="toggleAnonim(true)"
                                                {{ old('is_anonim') === '1' ? 'checked' : '' }}>
                                            <div class="ic"><i class="fas fa-user-secret"></i></div>
                                            <div><strong>Anonim (Rahasia)</strong><span class="desc">Identitas Anda tidak
                                                    perlu diisi</span></div>
                                        </label>
                                        <label class="anon-option" id="optNonAnonim">
                                            <input type="radio" name="is_anonim" value="0"
                                                onchange="toggleAnonim(false)"
                                                {{ old('is_anonim') === '0' ? 'checked' : '' }}>
                                            <div class="ic"><i class="fas fa-user-check"></i></div>
                                            <div><strong>Non-Anonim (Mencantumkan Identitas)</strong><span
                                                    class="desc">Agar tim investigasi dapat menghubungi Anda</span></div>
                                        </label>
                                    </div>
                                    <div id="anonimWarn" class="anonim-warn">
                                        <i class="fas fa-circle-exclamation"></i>
                                        Wajib memilih salah satu sebelum melanjutkan.
                                    </div>
                                </div>

                                <div class="step" data-key="identitas" data-label="Identitas" id="identitasFields">
                                    <div class="step-head">
                                        <h3>Identitas Pelapor</h3>
                                        <p>Data Anda dijaga kerahasiaannya oleh Tim Anti Fraud.</p>
                                    </div>
                                    <div class="form-grid">
                                        <div class="form-group"><label>Nama Lengkap</label><input type="text"
                                                name="nama_lengkap" value="{{ old('nama_lengkap') }}"></div>
                                        <div class="form-group"><label>Hubungan dengan DAPEN</label>
                                            <select name="hubungan_dapen">
                                                <option value="">-- Pilih --</option>
                                                @foreach ($hubunganDapen as $key => $label)
                                                    <option value="{{ $key }}"
                                                        {{ old('hubungan_dapen') == $key ? 'selected' : '' }}>
                                                        {{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group"><label>Nomor Identitas (NIK/NIP/No.
                                                Kepesertaan)</label><input type="text" name="nomor_identitas"
                                                value="{{ old('nomor_identitas') }}"><small
                                                class="help">Opsional</small></div>
                                        <div class="form-group"><label>Nomor WhatsApp/Telepon</label><input type="text"
                                                name="no_kontak" value="{{ old('no_kontak') }}"
                                                placeholder="08xxxxxxxxxx" inputmode="tel"><small class="help">Token
                                                akan dikirim ke nomor ini</small></div>
                                        <div class="form-group full"><label>Alamat Email Pribadi</label><input
                                                type="email" name="email_pribadi" value="{{ old('email_pribadi') }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="step" data-key="kejadian" data-label="Kejadian">
                                    <div class="step-head">
                                        <h3>Apa yang terjadi?</h3>
                                        <p>Ceritakan kejadian sejelas mungkin: di mana, kapan, dan bagaimana.</p>
                                    </div>
                                    <div class="form-group"><label>Kategori Pelaporan <span
                                                class="req">*</span></label>
                                        <select name="kategori_pengaduan" required>
                                            <option value="">-- Silahkan Pilih Kategori Pelaporan --</option>
                                            @foreach ($kategoriPengaduan as $nama => $deskripsi)
                                                <option value="{{ $nama }}"
                                                    {{ old('kategori_pengaduan') == $nama ? 'selected' : '' }}>
                                                    {{ $nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group"><label>Deskripsi Kejadian (Lokasi, Waktu, Rincian Kejadian)
                                            <span class="req">*</span></label>
                                        <textarea name="deskripsi_kejadian" rows="5" required>{{ old('deskripsi_kejadian') }}</textarea>
                                    </div>
                                    <div class="form-group"><label>Deskripsi Kerugian</label>
                                        <textarea name="deskripsi_kerugian" rows="3">{{ old('deskripsi_kerugian') }}</textarea><small class="help">Opsional</small>
                                    </div>
                                </div>

                                <div class="step" data-key="terlapor" data-label="Terlapor">
                                    <div class="step-head">
                                        <h3>Siapa yang dilaporkan?</h3>
                                        <p>Jika tidak tahu nama lengkap, tulis nama panggilan atau inisial. Bisa lebih
                                            dari satu orang jika ada keterlibatan pihak lain (mis. kolusi antar-divisi).</p>
                                    </div>
                                    <div id="terlaporList"></div>
                                    <button type="button" class="btn btn-outline" id="btnAddTerlapor"
                                        style="margin-top:6px;"><i class="fas fa-user-plus"></i> Tambah Terlapor</button>
                                </div>

                                <div class="step" data-key="bukti" data-label="Bukti">
                                    <div class="step-head">
                                        <h3>Bukti Pendukung <span
                                                style="font-weight:600;color:var(--muted);font-size:13px;">(Opsional)</span>
                                        </h3>
                                        <p>Lampirkan dokumen, foto, rekaman audio, atau video sebagai bukti pendukung.
                                            Boleh lebih dari satu file dalam satu laporan ini.</p>
                                    </div>
                                    <label class="bukti-drop" for="buktiInput">
                                        <i class="fas fa-cloud-arrow-up"></i>
                                        <strong>Klik untuk pilih file</strong>
                                        <span>PDF, Word, gambar, audio, atau video &middot; maks
                                            {{ $buktiMaxFiles }} file &middot; maks {{ $buktiMaxSizeMb }}MB/file</span>
                                    </label>
                                    <input type="file" id="buktiInput" name="bukti[]" multiple
                                        accept="{{ collect($buktiExt)->map(fn($e) => '.' . $e)->implode(',') }}"
                                        style="display:none;">
                                    <div id="buktiList" class="bukti-list">
                                        <p class="bukti-empty">Belum ada file dipilih.</p>
                                    </div>
                                </div>

                                <div class="step" data-key="review" data-label="Periksa">
                                    <div class="step-head">
                                        <h3>Periksa kembali laporan Anda</h3>
                                        <p>Pastikan data sudah benar sebelum dikirim. Gunakan tombol Kembali untuk mengubah.
                                        </p>
                                    </div>
                                    <div class="review-box" id="reviewBox"></div>
                                </div>

                                <div class="step-actions">
                                    <button type="button" class="btn btn-outline" id="btnPrev"><i
                                            class="fas fa-arrow-left"></i> Kembali</button>
                                    <button type="button" class="btn" id="btnNext">Lanjut <i
                                            class="fas fa-arrow-right"></i></button>
                                    <button type="submit" class="btn" id="btnSubmit" hidden><i
                                            class="fas fa-paper-plane"></i> Kirim Laporan</button>
                                </div>
                            </form>
                        </div>

                        {{-- ===== TAB: LACAK ===== --}}
                        <div id="lacak" class="tab-content">
                            <div class="lacak-wrap">
                                <div class="lacak-hero">
                                    <div class="ic"><i class="fas fa-ticket"></i></div>
                                    <h2 class="h-title">Lacak Status Laporan</h2>
                                    <p class="h-sub" style="margin-bottom:0;">Masukkan nomor tiket yang Anda terima saat
                                        mengirim laporan.</p>
                                </div>
                                <div class="lacak-input-row">
                                    <input type="text" id="lacakToken" placeholder="Contoh: dapenbrk-9a7Ai"
                                        autocomplete="off" autocapitalize="off">
                                    <button type="button" class="btn" id="btnLacak" onclick="lacakStatus()"><i
                                            class="fas fa-search"></i> Lacak</button>
                                </div>
                                <p class="lacak-hint">Nomor tiket diawali <button type="button"
                                        onclick="document.getElementById('lacakToken').value='dapenbrk-';document.getElementById('lacakToken').focus()">dapenbrk-</button>
                                </p>
                                <div id="lacakResult" class="lacak-result"></div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>

            {{-- ===== HUBUNGI KAMI ===== --}}
            <section class="contact-hero reveal" style="--bg-img:url('{{ asset('image/LAM Kepri.jpeg') }}')">
                <div class="cbg" aria-hidden="true"></div>
                <div class="container">
                    <div class="ch-wrap">
                        <h2>Hubungi Kami</h2>
                        <div class="glass-actions">
                            <a class="glass-btn" href="mailto:wbsdapenbrk@gmail.com"><i class="far fa-envelope"></i>
                                Layanan E-mail</a>
                            <a class="glass-btn" href="https://wa.me/628137964058" target="_blank" rel="noopener"><i
                                    class="fab fa-whatsapp"></i> Kontak WhatsApp</a>
                            <button type="button" class="glass-btn" onclick="goTab('pelaporan')"><i
                                    class="fas fa-bullhorn"></i> Buat Laporan</button>
                            <button type="button" class="glass-btn" onclick="goTab('lacak')"><i
                                    class="fas fa-magnifying-glass-location"></i> Lacak Laporan</button>
                        </div>
                    </div>
                </div>
            </section>

            <footer>
                <div class="container">
                    <div class="footer-grid">
                        <div class="footer-section">
                            <h3>Tentang Kami</h3>
                            <p style="color:#d1d5db;font-size:.95rem;line-height:1.9;">Dana Pensiun Bank Riau Kepri
                                memberikan jaminan kesejahteraan di masa pensiun dengan pengelolaan yang profesional dan
                                transparan.</p>
                            <div class="social-links"><a href="https://wa.me/628137964058" target="_blank"
                                    aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a></div>
                        </div>
                        <div class="footer-section">
                            <h3>Tautan Cepat</h3>
                            <ul>
                                <li><a href="{{ url('/') }}">Beranda</a></li>
                                <li><a href="{{ url('/profile') }}">Profil</a></li>
                                <li><a href="{{ url('/kepesertaan') }}">Kepesertaan</a></li>
                                <li><a href="{{ url('/warta') }}">Warta</a></li>
                                <li><a href="{{ route('simulasi') }}">Simulasi Manfaat</a></li>
                            </ul>
                        </div>
                        <div class="footer-section">
                            <h3>Layanan</h3>
                            <ul>
                                <li><a href="{{ route('simulasi') }}">Simulasi Manfaat</a></li>
                                <li><a href="{{ route('wbs.index') }}">Whistleblowing System</a></li>
                                <li><a href="{{ route('Pengaduan') }}">Pengaduan</a></li>
                                <li><a href="{{ route('formulir') }}">Download Formulir</a></li>
                            </ul>
                        </div>
                        <div class="footer-section">
                            <h3 style="margin-bottom:1rem;">Kontak &amp; Legalitas</h3>
                            <ul style="margin-bottom:2rem;">
                                <li style="display:flex;gap:.75rem;color:#d1d5db;margin-bottom:.5rem;"><i
                                        class="fas fa-map-marker-alt"
                                        style="margin-top:.25rem;color:#fbbf24;"></i><span>Jl. Arifin Ahmad No. 54-56 Kel
                                        Sidomulyo Timur Kec Marpoyan Damai Pekanbaru - 28125</span></li>
                                <li style="display:flex;gap:.75rem;color:#d1d5db;margin-bottom:.5rem;"><i
                                        class="fas fa-phone" style="color:#fbbf24;"></i><span>(0761) 5781181</span></li>
                                <li style="display:flex;gap:.75rem;color:#d1d5db;margin-bottom:1rem;"><i
                                        class="fas fa-envelope"
                                        style="color:#fbbf24;"></i><span>dapenbankriau@gmail.com</span></li>
                            </ul>
                            <div class="compliance-group">
                                <div class="compliance-item">
                                    <p>Terdaftar dan Diawasi Oleh:</p><a href="https://www.ojk.go.id" target="_blank"
                                        rel="noopener noreferrer"><img src="{{ asset('image/logo-ojk.jpg') }}"
                                            alt="OJK Logo" class="logo-img bg-white"></a>
                                </div>
                                <div class="compliance-item">
                                    <p>Terdaftar Sebagai Anggota:</p><a href="https://www.adpi.or.id" target="_blank"
                                        rel="noopener noreferrer"><img src="{{ asset('image/adpi.jpg') }}"
                                            alt="ADPI Logo" class="logo-img bg-white"></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="footer-bottom">
                        <p>&copy;Dana Pensiun Bank Riau Kepri</p>
                    </div>
                </div>
            </footer>

            <div class="toast" id="toast"></div>

            <script>
                const initialTab = @json(session('open_tab'));
                const hasErrors = @json($errors->any());
                const hasToken = @json((bool) session('success_token'));

                const $ = (s, r = document) => r.querySelector(s);
                const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
                const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#39;'
                } [c]));

                function toast(msg) {
                    const t = $('#toast');
                    t.textContent = msg;
                    t.classList.add('show');
                    clearTimeout(toast._t);
                    toast._t = setTimeout(() => t.classList.remove('show'), 2200);
                }

                window.addEventListener("load", () => setTimeout(() => $("#loader-wrapper").classList.add("loader-hide"), 300));
                $(".mobile-menu-btn")?.addEventListener("click", e => {
                    $("#mobileNav").classList.toggle("active");
                    e.currentTarget.classList.toggle("active");
                });

                /* ---------- Tab + sliding indicator ---------- */
                function moveTabBg() {
                    const active = $('.wbs-tab.active'),
                        bg = $('#tabBg');
                    if (!active || !bg) return;
                    bg.style.width = active.offsetWidth + 'px';
                    bg.style.transform = `translateX(${active.offsetLeft - 8}px)`;
                }

                function openTab(tabName) {
                    $$('.tab-content').forEach(el => el.classList.remove('active'));
                    $$('.wbs-tab').forEach(el => el.classList.toggle('active', el.dataset.tab === tabName));
                    $('#' + tabName).classList.add('active');
                    moveTabBg();
                    window.updateSpy && requestAnimationFrame(window.updateSpy);
                    window.updateWbsProcess && requestAnimationFrame(window.updateWbsProcess);
                }

                function goTab(name) {
                    openTab(name);
                    $('.wbs-card').scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }

                if (initialTab && ['informasi', 'pelaporan', 'lacak'].includes(initialTab)) openTab(initialTab);
                else if (hasErrors || hasToken) openTab('pelaporan');
                else openTab('informasi');

                /* ---------- Form stepper ---------- */
                const form = $('#formPelaporan');
                const allSteps = $$('.step', form);
                let cur = 0;

                const anonimChecked = () => $('input[name="is_anonim"]:checked');
                const hasAnonimChoice = () => !!anonimChecked();
                const isAnonim = () => anonimChecked()?.value === '1';
                const activeSteps = () => allSteps.filter(s => !(s.dataset.key === 'identitas' && isAnonim()));

                function toggleAnonim(anonim) {
                    $('#optAnonim').classList.toggle('checked', anonim);
                    $('#optNonAnonim').classList.toggle('checked', !anonim);
                    $('#anonimWarn')?.classList.remove('show');
                    renderStepper();
                }

                function renderStepper() {
                    const steps = activeSteps();
                    if (cur > steps.length - 1) cur = steps.length - 1;
                    $('#stepper').innerHTML = steps.map((s, n) => {
                        const state = n < cur ? 'done' : (n === cur ? 'current' : '');
                        const dot =
                            `<div class="st-dot ${state}"><div class="c">${n < cur ? '<i class="fas fa-check"></i>' : n + 1}</div><span>${esc(s.dataset.label)}</span></div>`;
                        const line = n < steps.length - 1 ? `<div class="st-line ${n < cur ? 'done' : ''}"><i></i></div>` :
                            '';
                        return dot + line;
                    }).join('');
                    allSteps.forEach(s => s.classList.remove('active'));
                    steps[cur].classList.add('active');
                    const last = cur === steps.length - 1;
                    $('#btnPrev').style.visibility = cur === 0 ? 'hidden' : 'visible';
                    $('#btnNext').hidden = last;
                    $('#btnSubmit').hidden = !last;
                    if (last) buildReview();
                }

                /* ---------- Multi-terlapor: baris dinamis ---------- */
                const JABATAN_OPTIONS = @json($jabatanTerlapor);
                let terlaporSeq = 0;

                function jabatanOptionsHtml(selected = '') {
                    return '<option value="">-- Pilih --</option>' + JABATAN_OPTIONS.map(j =>
                        `<option value="${esc(j)}" ${j === selected ? 'selected' : ''}>${esc(j)}</option>`).join('');
                }

                function terlaporRowHtml(idx) {
                    return `
                    <div class="terlapor-row" data-idx="${idx}">
                        <div class="terlapor-row-head">
                            <span class="terlapor-badge"><i class="fas fa-user-tag"></i> Terlapor</span>
                            <button type="button" class="terlapor-remove" onclick="removeTerlapor(${idx})" aria-label="Hapus terlapor">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                        <div class="form-grid">
                            <div class="form-group"><label>Nama Lengkap / Inisial Terlapor <span class="req">*</span></label>
                                <input type="text" name="terlapor[${idx}][nama_terlapor]" required></div>
                            <div class="form-group"><label>Jabatan / Divisi Terlapor</label>
                                <select name="terlapor[${idx}][jabatan_terlapor]">${jabatanOptionsHtml()}</select>
                            </div>
                            <div class="form-group full"><label>Informasi Tambahan (Opsional)</label>
                                <textarea name="terlapor[${idx}][info_tambahan_terlapor]" rows="2"
                                    placeholder="Ciri-ciri fisik, NIP, atau info lain yang membantu identifikasi"></textarea>
                            </div>
                        </div>
                    </div>`;
                }

                function renumberTerlapor() {
                    const rows = $$('.terlapor-row');
                    rows.forEach((row, i) => {
                        row.querySelector('.terlapor-badge').innerHTML =
                            `<i class="fas fa-user-tag"></i> Terlapor ${i + 1}`;
                        row.querySelector('.terlapor-remove').style.visibility = rows.length > 1 ? 'visible' : 'hidden';
                    });
                }

                function addTerlaporRow() {
                    const idx = terlaporSeq++;
                    $('#terlaporList').insertAdjacentHTML('beforeend', terlaporRowHtml(idx));
                    renumberTerlapor();
                }

                window.removeTerlapor = function(idx) {
                    const row = document.querySelector(`.terlapor-row[data-idx="${idx}"]`);
                    if (row) row.remove();
                    if (!$$('.terlapor-row').length) addTerlaporRow();
                    else renumberTerlapor();
                };

                $('#btnAddTerlapor').onclick = addTerlaporRow;
                addTerlaporRow(); // mulai dengan satu baris terlapor

                /* ---------- Bukti pendukung: multi-file ---------- */
                const buktiInput = $('#buktiInput');
                const buktiList = $('#buktiList');
                const BUKTI_MAX_FILES = @json($buktiMaxFiles);
                const BUKTI_MAX_BYTES = @json($buktiMaxSizeMb) * 1024 * 1024;
                const BUKTI_BLOCKED = ['php', 'php3', 'php4', 'php5', 'php7', 'php8', 'phtml', 'phar',
                    'exe', 'msi', 'bat', 'cmd', 'com', 'scr', 'dll', 'sh', 'ps1', 'vbs',
                    'js', 'jar', 'html', 'htm', 'htaccess', 'cgi', 'pl', 'py'
                ];
                let buktiFiles = [];

                function buktiIcon(name) {
                    const ext = (name.split('.').pop() || '').toLowerCase();
                    if (['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'heic'].includes(ext)) return 'fa-file-image';
                    if (['mp3', 'wav', 'ogg', 'm4a', 'aac', 'amr', 'opus', 'flac'].includes(ext)) return 'fa-file-audio';
                    if (['mp4', 'mov', 'avi', 'mkv', 'webm', '3gp', 'wmv', 'flv'].includes(ext)) return 'fa-file-video';
                    if (ext === 'pdf') return 'fa-file-pdf';
                    if (['doc', 'docx'].includes(ext)) return 'fa-file-word';
                    if (['xls', 'xlsx', 'csv'].includes(ext)) return 'fa-file-excel';
                    return 'fa-file';
                }

                function formatSize(bytes) {
                    if (bytes < 1024) return bytes + ' B';
                    if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
                    return (bytes / 1024 / 1024).toFixed(1) + ' MB';
                }

                function syncBuktiInput() {
                    const dt = new DataTransfer();
                    buktiFiles.forEach(f => dt.items.add(f));
                    buktiInput.files = dt.files;
                }

                function renderBuktiList() {
                    buktiList.innerHTML = buktiFiles.length ? buktiFiles.map((f, i) => `
        <div class="bukti-item">
            <i class="fas ${buktiIcon(f.name)}"></i>
            <span class="bukti-name" title="${esc(f.name)}">${esc(f.name)}</span>
            <span class="bukti-size">${formatSize(f.size)}</span>
            <button type="button" class="bukti-remove" onclick="removeBukti(${i})" aria-label="Hapus file">
                <i class="fas fa-xmark"></i>
            </button>
        </div>`).join('') : '<p class="bukti-empty">Belum ada file dipilih.</p>';
                }

                window.removeBukti = function(idx) {
                    buktiFiles.splice(idx, 1);
                    syncBuktiInput();
                    renderBuktiList();
                };

                buktiInput?.addEventListener('change', () => {
                    const baru = Array.from(buktiInput.files);
                    const ditolak = [];

                    baru.forEach(f => {
                        const ext = (f.name.split('.').pop() || '').toLowerCase();
                        if (!f.name.includes('.') || BUKTI_BLOCKED.includes(ext)) {
                            ditolak.push(f.name + ' (jenis file tidak diizinkan)');
                        } else if (f.size > BUKTI_MAX_BYTES) {
                            ditolak.push(f.name + ' (melebihi ' + (BUKTI_MAX_BYTES / 1024 / 1024) + ' MB)');
                        } else if (buktiFiles.length >= BUKTI_MAX_FILES) {
                            ditolak.push(f.name + ' (maksimal ' + BUKTI_MAX_FILES + ' file)');
                        } else if (!buktiFiles.some(x => x.name === f.name && x.size === f.size)) {
                            buktiFiles.push(f);
                        }
                    });

                    syncBuktiInput();
                    renderBuktiList();
                    if (ditolak.length) toast('Tidak ditambahkan: ' + ditolak.join(', '));
                });

                buktiInput?.addEventListener('change', renderBuktiList);

                function validateStep() {
                    const step = activeSteps()[cur];

                    if (step.dataset.key === 'anonim') {
                        if (!hasAnonimChoice()) {
                            toast('Silakan pilih Anonim atau Non-Anonim terlebih dahulu.');
                            $('#anonimWarn')?.classList.add('show');
                            return false;
                        }
                        $('#anonimWarn')?.classList.remove('show');
                        return true;
                    }

                    if (step.dataset.key === 'terlapor') {
                        const rows = $$('.terlapor-row');
                        let ok = rows.length > 0,
                            firstBad = null;
                        rows.forEach(row => {
                            const inp = row.querySelector('[name*="[nama_terlapor]"]');
                            const bad = !inp.value.trim();
                            inp.closest('.form-group')?.classList.toggle('invalid', bad);
                            if (bad) {
                                ok = false;
                                firstBad = firstBad || inp;
                            }
                        });
                        if (!ok) {
                            toast('Lengkapi nama/inisial setiap terlapor, atau hapus baris yang kosong.');
                            firstBad?.focus();
                        }
                        return ok;
                    }

                    let ok = true,
                        firstBad = null;
                    $$('input, select, textarea', step).forEach(f => {
                        const g = f.closest('.form-group');
                        const invalid = (f.hasAttribute('required') && !f.value.trim()) || (f.type === 'email' && f.value &&
                            !f.checkValidity());
                        g?.classList.toggle('invalid', invalid);
                        if (invalid) {
                            ok = false;
                            firstBad = firstBad || f;
                        }
                    });
                    if (!ok) {
                        toast('Lengkapi kolom yang ditandai terlebih dahulu.');
                        firstBad.focus();
                    }
                    return ok;
                }
                const scrollToStepper = () => $('#stepper').scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });

                $('#btnNext').onclick = () => {
                    if (validateStep()) {
                        cur++;
                        renderStepper();
                        scrollToStepper();
                    }
                };
                $('#btnPrev').onclick = () => {
                    if (cur > 0) cur--;
                    renderStepper();
                    scrollToStepper();
                };

                form.addEventListener('keydown', e => {
                    if (e.key === 'Enter' && e.target.tagName !== 'TEXTAREA') {
                        e.preventDefault();
                        if (!$('#btnNext').hidden) $('#btnNext').click();
                    }
                });

                form.addEventListener('submit', e => {
                    const steps = activeSteps();
                    if (cur !== steps.length - 1) {
                        e.preventDefault();
                        return;
                    }
                    if (!hasAnonimChoice()) {
                        e.preventDefault();
                        cur = steps.findIndex(s => s.dataset.key === 'anonim');
                        renderStepper();
                        validateStep();
                        return;
                    }
                    for (let n = 0; n < steps.length - 1; n++) {
                        if (steps[n].dataset.key === 'terlapor') {
                            const rows = $$('.terlapor-row');
                            const bad = !rows.length || rows.some(row => !row.querySelector('[name*="[nama_terlapor]"]')
                                .value.trim());
                            if (bad) {
                                e.preventDefault();
                                cur = n;
                                renderStepper();
                                validateStep();
                                return;
                            }
                            continue;
                        }
                        const bad = $$('[required]', steps[n]).find(f => !f.value.trim());
                        if (bad) {
                            e.preventDefault();
                            cur = n;
                            renderStepper();
                            validateStep();
                            return;
                        }
                    }
                    if (isAnonim()) $$('input, select', $('#identitasFields')).forEach(f => f.value = '');
                    const b = $('#btnSubmit');
                    b.disabled = true;
                    b.innerHTML = '<i class="fas fa-spinner spin"></i> Mengirim...';
                });

                function buildReview() {
                    const v = n => (form.elements[n]?.value || '').trim();
                    const sel = n => {
                        const f = form.elements[n];
                        return f && f.selectedOptions ? (f.value ? f.selectedOptions[0].text : '') : '';
                    };
                    const empty = '<em class="rv-empty">Tidak diisi</em>';
                    const field = (label, val, icon, full = false) =>
                        `<div class="rv-field ${full?'full':''}"><small><i class="fas ${icon}"></i> ${esc(label)}</small><div class="rv-val">${val ? esc(val) : empty}</div></div>`;
                    const rawField = (label, html, icon, full = false) =>
                        `<div class="rv-field ${full?'full':''}"><small><i class="fas ${icon}"></i> ${esc(label)}</small>${html}</div>`;
                    const group = (title, icon, body) =>
                        `<div class="rv-group"><div class="rv-head"><span class="rv-ic"><i class="fas ${icon}"></i></span><h4>${title}</h4></div><div class="rv-body">${body}</div></div>`;

                    const anon = isAnonim();
                    let pelapor = rawField('Status Pelapor', anon ?
                        '<span class="rv-chip anon"><i class="fas fa-user-secret"></i> Anonim (Rahasia)</span>' :
                        '<span class="rv-chip non"><i class="fas fa-user-check"></i> Non-Anonim</span>', 'fa-shield-halved',
                        true);
                    if (!anon) {
                        pelapor += field('Nama Pelapor', v('nama_lengkap'), 'fa-user');
                        pelapor += field('Hubungan dengan DAPEN', sel('hubungan_dapen'), 'fa-link');
                        pelapor += field('No. Identitas', v('nomor_identitas'), 'fa-id-card');
                        pelapor += field('No. WhatsApp/Telepon', v('no_kontak'), 'fa-phone');
                        pelapor += field('Email', v('email_pribadi'), 'fa-envelope', true);
                    } else {
                        pelapor +=
                            `<div class="rv-note" style="grid-column:1/-1;"><i class="fas fa-lock"></i><div>Identitas Anda tidak akan dicantumkan dalam laporan ini.</div></div>`;
                    }

                    const kat = sel('kategori_pengaduan');
                    const kejadian = rawField('Kategori', kat ?
                            `<span class="rv-chip kat"><i class="fas fa-tag"></i> ${esc(kat)}</span>` :
                            `<div class="rv-val">${empty}</div>`, 'fa-layer-group', true) +
                        field('Deskripsi Kejadian', v('deskripsi_kejadian'), 'fa-file-lines', true) +
                        field('Deskripsi Kerugian', v('deskripsi_kerugian'), 'fa-coins', true);

                    const terlaporRows = $$('.terlapor-row').map((row, i) => {
                        const nama = row.querySelector('[name*="[nama_terlapor]"]').value.trim();
                        const jabSel = row.querySelector('[name*="[jabatan_terlapor]"]');
                        const jab = jabSel && jabSel.value ? jabSel.selectedOptions[0].text : '';
                        const info = row.querySelector('[name*="[info_tambahan_terlapor]"]').value.trim();
                        return `<div class="rv-terlapor-item">
                            <div class="rv-terlapor-head"><i class="fas fa-user-tag"></i> Terlapor ${i + 1}${nama ? ': ' + esc(nama) : ''}</div>
                            ${jab ? `<div class="rv-terlapor-sub">Jabatan: ${esc(jab)}</div>` : ''}
                            ${info ? `<div class="rv-terlapor-sub">Info: ${esc(info)}</div>` : ''}
                        </div>`;
                    }).join('');
                    const terlapor = rawField('Daftar Terlapor', terlaporRows || `<div class="rv-val">${empty}</div>`,
                        'fa-users', true);

                    const buktiFiles = buktiInput ? Array.from(buktiInput.files) : [];
                    const buktiHtml = buktiFiles.length ?
                        `<div class="rv-bukti-list">${buktiFiles.map(f => `<span class="rv-bukti-chip"><i class="fas ${buktiIcon(f.name)}"></i> ${esc(f.name)}</span>`).join('')}</div>` :
                        `<div class="rv-val"><em class="rv-empty">Tidak ada file dilampirkan</em></div>`;
                    const bukti = rawField('File Terlampir', buktiHtml, 'fa-paperclip', true);

                    $('#reviewBox').innerHTML = group('Data Pelapor', 'fa-user-shield', pelapor) +
                        group('Rincian Kejadian', 'fa-triangle-exclamation', kejadian) +
                        group('Pihak Terlapor', 'fa-user-tag', terlapor) +
                        group('Bukti Pendukung', 'fa-paperclip', bukti);
                }

                // Tidak ada pilihan default — pengguna wajib memilih Anonim/Non-Anonim sendiri.
                if (hasAnonimChoice()) toggleAnonim(isAnonim());
                renderStepper();
                if (hasErrors) {
                    cur = 0;
                    renderStepper();
                }

                function copyToken() {
                    const text = $('#tokenValue').innerText.trim();
                    const ok = () => toast('Token disalin: ' + text);
                    const fail = () => toast('Gagal menyalin. Tekan dan tahan token untuk menyalin manual.');
                    const legacyCopy = () => {
                        const ta = document.createElement('textarea');
                        ta.value = text;
                        ta.setAttribute('readonly', '');
                        ta.style.cssText = 'position:fixed;top:0;left:0;opacity:0;';
                        document.body.appendChild(ta);
                        ta.focus();
                        ta.select();
                        ta.setSelectionRange(0, text.length);
                        let success = false;
                        try {
                            success = document.execCommand('copy');
                        } catch (e) {
                            success = false;
                        }
                        document.body.removeChild(ta);
                        success ? ok() : fail();
                    };
                    if (navigator.clipboard && window.isSecureContext) navigator.clipboard.writeText(text).then(ok).catch(
                        legacyCopy);
                    else legacyCopy();
                }

                const FLOW = [{
                        key: 'diajukan',
                        label: 'Laporan diajukan',
                        desc: 'Laporan Anda sudah masuk ke sistem.'
                    },
                    {
                        key: 'diterima',
                        label: 'Laporan diterima',
                        desc: 'Tim Anti Fraud menerima laporan Anda.'
                    },
                    {
                        key: 'dalam_antrian',
                        label: 'Dalam antrian',
                        desc: 'Menunggu giliran untuk diperiksa.'
                    },
                    {
                        key: 'diproses',
                        label: 'Sedang diproses',
                        desc: 'Laporan sedang divalidasi dan ditindaklanjuti.'
                    },
                    {
                        key: 'selesai',
                        label: 'Selesai',
                        desc: 'Laporan sudah ditindaklanjuti.'
                    },
                ];

                function buildTimeline(status) {
                    if (status === 'ditolak') {
                        return `<ul class="timeline">
                            <li class="done"><span class="tl-dot"><i class="fas fa-check"></i></span><strong>Laporan diajukan</strong>Laporan Anda sudah masuk ke sistem.</li>
                            <li class="bad"><span class="tl-dot"><i class="fas fa-xmark"></i></span><strong>Laporan ditolak</strong>Laporan tidak dapat ditindaklanjuti. Lihat catatan di bawah.</li>
                        </ul>`;
                    }
                    const idx = FLOW.findIndex(f => f.key === status);
                    return `<ul class="timeline">` + FLOW.map((f, n) => {
                        const cls = idx === -1 ? '' : (n < idx || status === 'selesai' ? 'done' : (n === idx ? 'now' : ''));
                        const icon = cls === 'done' ? 'fa-check' : (cls === 'now' ? 'fa-hourglass-half' : 'fa-circle');
                        return `<li class="${cls}"><span class="tl-dot"><i class="fas ${icon}"></i></span><strong>${f.label}</strong>${f.desc}</li>`;
                    }).join('') + `</ul>`;
                }

                function lacakStatus() {
                    const token = $('#lacakToken').value.trim();
                    const resultBox = $('#lacakResult');
                    const btn = $('#btnLacak');
                    if (!token) {
                        toast('Masukkan nomor tiket terlebih dahulu.');
                        $('#lacakToken').focus();
                        return;
                    }
                    btn.disabled = true;
                    btn.innerHTML = '<i class="fas fa-spinner spin"></i> Mencari';

                    fetch("{{ route('wbs.lacak') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({
                                ticket_token: token
                            }),
                        })
                        .then(res => res.json())
                        .then(data => {
                            resultBox.classList.add('show');
                            if (!data.found) {
                                resultBox.innerHTML =
                                    `<div class="res-error"><i class="fas fa-circle-exclamation"></i><div>${esc(data.message)}</div></div>`;
                                return;
                            }
                            resultBox.innerHTML = `
                            <div class="res-card">
                                <span class="status-badge status-${esc(data.status)}"><i class="fas fa-circle-info"></i> ${esc(data.status_label)}</span>
                                <div class="res-meta">
                                    <div><small>Nomor Tiket</small><strong>${esc(data.ticket_token)}</strong></div>
                                    <div><small>Kategori</small><strong>${esc(data.kategori_pengaduan)}</strong></div>
                                    <div><small>Tanggal Lapor</small><strong>${esc(data.tanggal_lapor)}</strong></div>
                                </div>
                                ${buildTimeline(data.status)}
                                ${data.catatan_admin ? `<div class="note-box"><strong>Catatan dari tim:</strong><br>${esc(data.catatan_admin)}</div>` : ''}
                            </div>`;
                            resultBox.scrollIntoView({
                                behavior: 'smooth',
                                block: 'nearest'
                            });
                        })
                        .catch(() => {
                            resultBox.classList.add('show');
                            resultBox.innerHTML =
                                `<div class="res-error"><i class="fas fa-circle-exclamation"></i><div>Terjadi kesalahan, coba lagi.</div></div>`;
                        })
                        .finally(() => {
                            btn.disabled = false;
                            btn.innerHTML = '<i class="fas fa-search"></i> Lacak';
                        });
                }
                $('#lacakToken').addEventListener('keydown', e => {
                    if (e.key === 'Enter') lacakStatus();
                });

                const io = 'IntersectionObserver' in window ? new IntersectionObserver(entries => {
                    entries.forEach(en => {
                        if (en.isIntersecting) {
                            en.target.classList.add('in');
                            io.unobserve(en.target);
                        }
                    });
                }, {
                    threshold: .15
                }) : null;
                $$('.reveal').forEach(el => io ? io.observe(el) : el.classList.add('in'));
            </script>

            <script>
                (function() {
                    const $ = (s, r = document) => r.querySelector(s);
                    const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
                    const REF = 0.55;

                    const hs = $$('.hero-slider .slide'),
                        hd = $$('.hero-slider .dot');
                    let hc = 0;

                    function showHero(n) {
                        hc = (n + hs.length) % hs.length;
                        hs.forEach((s, i) => s.classList.toggle('active', i === hc));
                        hd.forEach((d, i) => d.classList.toggle('active', i === hc));
                    }
                    window.changeSlide = showHero;
                    if (hs.length > 1) setInterval(() => showHero(hc + 1), 5000);

                    const spies = $$('.spy').map(root => {
                        const items = $$('.spy-item', root);
                        const dots = items.map(i => $('.spy-dot', i));
                        const rail = $('.spy-rail', root),
                            fill = $('.spy-fill', rail);
                        const center = d => {
                            const r = d.getBoundingClientRect();
                            return r.top + r.height / 2;
                        };
                        items.forEach((it, n) => it.addEventListener('click', () => window.scrollTo({
                            top: scrollY + center(dots[n]) - innerHeight * REF + 1,
                            behavior: 'smooth'
                        })));
                        return function update() {
                            if (!items.length || !root.offsetParent) return;
                            const y0 = center(dots[0]),
                                y1 = center(dots[dots.length - 1]);
                            rail.style.top = (y0 - root.getBoundingClientRect().top) + 'px';
                            rail.style.height = Math.max(0, y1 - y0) + 'px';
                            const ref = innerHeight * REF;
                            fill.style.height = Math.min(Math.max(ref - y0, 0), Math.max(0, y1 - y0)) + 'px';
                            let act = 0;
                            dots.forEach((d, n) => {
                                if (center(d) <= ref) act = n;
                            });
                            items.forEach((it, n) => {
                                it.classList.toggle('active', n === act);
                                it.classList.toggle('passed', n < act);
                            });
                        };
                    });
                    window.updateSpy = () => spies.forEach(f => f());

                    const header = $('#mainHeader'),
                        bar = $('#pageProgress');
                    let tick = false;

                    function onScroll() {
                        if (tick) return;
                        tick = true;
                        requestAnimationFrame(() => {
                            tick = false;
                            header?.classList.toggle('scrolled', scrollY > 50);
                            const h = document.documentElement.scrollHeight - innerHeight;
                            if (bar) bar.style.width = (h > 0 ? scrollY / h * 100 : 0) + '%';
                            window.updateSpy();
                        });
                    }
                    addEventListener('scroll', onScroll, {
                        passive: true
                    });
                    addEventListener('resize', () => {
                        onScroll();
                        moveTabBg();
                    });
                    addEventListener('load', onScroll);
                    onScroll();
                })();
            </script>

            <script>
                (function() {
                    const contactSec = document.querySelector('.contact-hero'),
                        bg = contactSec && contactSec.querySelector('.cbg');
                    if (!bg || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                    let tick = false;

                    function move() {
                        tick = false;
                        const r = contactSec.getBoundingClientRect();
                        if (r.bottom < 0 || r.top > innerHeight) return;
                        const p = (r.top + r.height / 2) - innerHeight / 2;
                        const max = r.height * 0.2;
                        const y = Math.max(-max, Math.min(max, -p * 0.28));
                        bg.style.transform = 'translate3d(0,' + y.toFixed(1) + 'px,0) scale(1.1)';
                    }
                    const req = () => {
                        if (!tick) {
                            tick = true;
                            requestAnimationFrame(move);
                        }
                    };
                    addEventListener('scroll', req, {
                        passive: true
                    });
                    addEventListener('resize', req);
                    addEventListener('load', req);
                    req();
                })();
            </script>

            {{-- ===== Animasi: Prosedur Pelaporan WBS (zigzag timeline) ===== --}}
            <script>
                (function() {
                    const root = document.getElementById('wbsProcess');
                    if (!root) return;

                    const zig = document.getElementById('wbsZigzag');
                    const svg = document.getElementById('wbsConnector');
                    const yesLabel = document.getElementById('wbsYesLabel');
                    const steps = Array.from(root.querySelectorAll('.wbs-step'));
                    const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
                    const desktop = matchMedia('(min-width: 1280px)');
                    const NS = 'http://www.w3.org/2000/svg';
                    const ANCHOR = 78; // tinggi titik sambung dari tepi atas kartu (px)
                    const YES_SEG = 2; // segmen tahap 03 -> 04 (jalur YA)

                    const drawn = steps.map(() => false);
                    let segs = [];

                    root.classList.add('wbs-js');

                    /* ---------- Bangun konektor SVG (hanya desktop) ---------- */
                    function build() {
                        const W = zig.offsetWidth,
                            H = zig.offsetHeight;
                        svg.innerHTML = '';
                        segs = [];
                        if (!desktop.matches || !W) return;

                        svg.setAttribute('viewBox', '0 0 ' + W + ' ' + H);
                        svg.setAttribute('width', W);
                        svg.setAttribute('height', H);

                        const pts = steps.map(li => {
                            const c = li.querySelector('.wbs-step-card');
                            const l = li.offsetLeft + c.offsetLeft;
                            return {
                                l: l,
                                r: l + c.offsetWidth,
                                y: li.offsetTop + c.offsetTop + ANCHOR
                            };
                        });

                        for (let i = 0; i < steps.length - 1; i++) {
                            const a = pts[i],
                                b = pts[i + 1];
                            const x1 = a.r + 1,
                                y1 = a.y,
                                x2 = b.l - 10,
                                y2 = b.y;
                            const dx = (x2 - x1) * 0.55;
                            const d = 'M' + x1 + ' ' + y1 + ' C' + (x1 + dx) + ' ' + y1 + ', ' + (x2 - dx) + ' ' + y2 +
                                ', ' + x2 + ' ' + y2;
                            const yes = i === YES_SEG;

                            const halo = document.createElementNS(NS, 'path');
                            halo.setAttribute('class', 'wbs-conn-halo');
                            halo.setAttribute('d', d);
                            const line = document.createElementNS(NS, 'path');
                            line.setAttribute('class', 'wbs-conn-line' + (yes ? ' is-yes' : ''));
                            line.setAttribute('d', d);
                            const dot = document.createElementNS(NS, 'circle');
                            dot.setAttribute('class', 'wbs-conn-dot');
                            dot.setAttribute('cx', x1);
                            dot.setAttribute('cy', y1);
                            dot.setAttribute('r', 5);
                            const arrow = document.createElementNS(NS, 'polygon');
                            arrow.setAttribute('class', 'wbs-conn-arrow' + (yes ? ' is-yes' : ''));
                            arrow.setAttribute('points', (b.l - 12) + ',' + (y2 - 6) + ' ' + (b.l - 2) + ',' + y2 + ' ' + (
                                b.l - 12) + ',' + (y2 + 6));

                            svg.append(halo, line, dot, arrow);

                            const paths = [halo, line];
                            paths.forEach(p => {
                                const len = p.getTotalLength();
                                p.style.strokeDasharray = len;
                                p.style.strokeDashoffset = drawn[i] ? 0 : len;
                            });
                            if (drawn[i]) {
                                dot.style.opacity = 1;
                                arrow.style.opacity = 1;
                            }
                            segs[i] = {
                                paths: paths,
                                dot: dot,
                                arrow: arrow
                            };

                            if (yes && yesLabel) {
                                yesLabel.style.left = ((x1 + x2) / 2) + 'px';
                                yesLabel.style.top = ((y1 + y2) / 2) + 'px';
                                yesLabel.classList.toggle('is-on', !!drawn[i]);
                            }
                        }
                    }

                    /* ---------- Gambar satu segmen dengan animasi ---------- */
                    function drawSeg(i, delay) {
                        drawn[i] = true;
                        const s = segs[i];
                        if (!s) return;
                        if (reduce) {
                            s.paths.forEach(p => p.style.strokeDashoffset = 0);
                            s.dot.style.opacity = 1;
                            s.arrow.style.opacity = 1;
                            if (i === YES_SEG) yesLabel.classList.add('is-on');
                            return;
                        }
                        void svg.getBoundingClientRect(); // paksa reflow agar transisi berjalan
                        s.paths.forEach(p => {
                            p.style.transition = 'stroke-dashoffset .8s cubic-bezier(.4,0,.2,1) ' + delay + 's';
                            p.style.strokeDashoffset = 0;
                        });
                        s.dot.style.transition = 'opacity .3s ease ' + delay + 's';
                        s.dot.style.opacity = 1;
                        s.arrow.style.transition = 'opacity .3s ease ' + (delay + .7) + 's';
                        s.arrow.style.opacity = 1;
                        if (i === YES_SEG && yesLabel) {
                            yesLabel.style.transitionDelay = (delay + .5) + 's';
                            yesLabel.classList.add('is-on');
                        }
                    }

                    /* ---------- Progres garis tengah/kiri (tablet & mobile) ---------- */
                    function progress() {
                        if (desktop.matches) return;
                        if (reduce) {
                            root.style.setProperty('--wbs-p', 1);
                            return;
                        }
                        const r = zig.getBoundingClientRect();
                        if (!r.height) return;
                        const p = Math.min(1, Math.max(0, (innerHeight * 0.6 - r.top) / r.height));
                        root.style.setProperty('--wbs-p', p.toFixed(3));
                    }

                    /* ---------- Reveal tahapan saat terlihat ---------- */
                    function reveal(list) {
                        build();
                        const stagger = desktop.matches ? 0.55 : 0.1;
                        list.forEach((el, k) => {
                            const i = steps.indexOf(el);
                            const delay = reduce ? 0 : k * stagger;
                            el.style.setProperty('--d', delay + 's');
                            el.classList.add('is-visible');
                            if (i < steps.length - 1) {
                                if (desktop.matches) drawSeg(i, delay + 0.35);
                                else drawn[i] = true;
                            }
                        });
                    }

                    if (reduce || !('IntersectionObserver' in window)) {
                        steps.forEach(el => el.classList.add('is-visible'));
                        steps.forEach((_, i) => drawn[i] = true);
                    } else {
                        const io = new IntersectionObserver(entries => {
                            const vis = entries.filter(e => e.isIntersecting).map(e => e.target)
                                .sort((a, b) => steps.indexOf(a) - steps.indexOf(b));
                            if (!vis.length) return;
                            vis.forEach(el => io.unobserve(el));
                            reveal(vis);
                        }, {
                            threshold: 0.15,
                            rootMargin: '0px 0px -6% 0px'
                        });
                        steps.forEach(el => io.observe(el));
                    }

                    /* ---------- Rebuild saat ukuran berubah / tab dibuka ---------- */
                    let raf = 0;

                    function refresh() {
                        cancelAnimationFrame(raf);
                        raf = requestAnimationFrame(() => {
                            build();
                            progress();
                        });
                    }
                    window.updateWbsProcess = refresh;

                    if ('ResizeObserver' in window) new ResizeObserver(refresh).observe(zig);
                    addEventListener('resize', refresh);
                    addEventListener('load', refresh);
                    addEventListener('scroll', () => {
                        if (!desktop.matches) requestAnimationFrame(progress);
                    }, {
                        passive: true
                    });
                    if (desktop.addEventListener) desktop.addEventListener('change', refresh);
                    refresh();
                })();
            </script>

            <script>
                window.backsoundPlaylist = [
                    "{{ asset('image/Jingle1.mp3') }}",
                    "{{ asset('image/Jingle2.mp3') }}",
                    "{{ asset('image/Jingle3.mp3') }}"
                ];
            </script>
            <script src="{{ asset('js/backsound.js') }}"></script>

        </div>
    </body>

    </html>
@endsection
