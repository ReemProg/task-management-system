<!DOCTYPE html><html class="light" lang="en"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Focus - Dashboard</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Geist:wght@100..900&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                "on-tertiary-fixed": "#2a1700",
                "surface-bright": "#f8f9ff",
                "on-secondary": "#ffffff",
                "surface-dim": "#cbdbf5",
                "surface-container": "#e5eeff",
                "on-primary": "#ffffff",
                "secondary-fixed": "#6ffbbe",
                "surface-container-lowest": "#ffffff",
                "tertiary-fixed-dim": "#ffb95f",
                "tertiary": "#684000",
                "inverse-primary": "#c3c0ff",
                "on-primary-container": "#dad7ff",
                "surface-container-low": "#eff4ff",
                "secondary": "#006c49",
                "primary-fixed-dim": "#c3c0ff",
                "on-tertiary": "#ffffff",
                "on-surface-variant": "#464555",
                "error": "#ba1a1a",
                "primary-fixed": "#e2dfff",
                "inverse-on-surface": "#eaf1ff",
                "on-primary-fixed": "#0f0069",
                "on-secondary-fixed": "#002113",
                "on-secondary-container": "#00714d",
                "outline-variant": "#c7c4d8",
                "surface-tint": "#4d44e3",
                "secondary-fixed-dim": "#4edea3",
                "primary": "#3525cd",
                "tertiary-fixed": "#ffddb8",
                "background": "#f8f9ff",
                "surface-variant": "#d3e4fe",
                "on-error": "#ffffff",
                "on-tertiary-container": "#ffd4a4",
                "error-container": "#ffdad6",
                "on-surface": "#0b1c30",
                "surface-container-highest": "#d3e4fe",
                "on-error-container": "#93000a",
                "surface-container-high": "#dce9ff",
                "on-secondary-fixed-variant": "#005236",
                "tertiary-container": "#885500",
                "primary-container": "#4f46e5",
                "surface": "#f8f9ff",
                "inverse-surface": "#213145",
                "on-primary-fixed-variant": "#3323cc",
                "on-tertiary-fixed-variant": "#653e00",
                "outline": "#777587",
                "on-background": "#0b1c30",
                "secondary-container": "#6cf8bb"
            },
            "borderRadius": {
                "DEFAULT": "0.25rem",
                "lg": "0.5rem",
                "xl": "0.75rem",
                "full": "9999px"
            },
            "spacing": {
                "base": "8px",
                "stack-md": "12px",
                "container-max": "1200px",
                "stack-lg": "24px",
                "gutter-desktop": "24px",
                "gutter-mobile": "16px",
                "stack-sm": "4px"
            },
            "fontFamily": {
                "headline-md": ["Geist"],
                "label-md": ["Geist"],
                "label-sm": ["Geist"],
                "body-md": ["Geist"],
                "headline-lg": ["Geist"],
                "headline-lg-mobile": ["Geist"],
                "body-lg": ["Geist"]
            },
            "fontSize": {
                "headline-md": ["20px", {"lineHeight": "28px", "letterSpacing": "-0.01em", "fontWeight": "600"}],
                "label-md": ["12px", {"lineHeight": "16px", "letterSpacing": "0.02em", "fontWeight": "500"}],
                "label-sm": ["11px", {"lineHeight": "14px", "letterSpacing": "0.03em", "fontWeight": "500"}],
                "body-md": ["14px", {"lineHeight": "20px", "letterSpacing": "0", "fontWeight": "400"}],
                "headline-lg": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.02em", "fontWeight": "600"}],
                "headline-lg-mobile": ["24px", {"lineHeight": "32px", "letterSpacing": "-0.02em", "fontWeight": "600"}],
                "body-lg": ["16px", {"lineHeight": "24px", "letterSpacing": "0", "fontWeight": "400"}]
            }
          },
        },
      }
    </script>
<style>
      body { font-family: 'Geist', sans-serif; }
      .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
      }
      .card-elevation {
        box-shadow: 0px 4px 6px -1px rgba(0, 0, 0, 0.05), 0px 2px 4px -1px rgba(0, 0, 0, 0.03);
      }
    </style>
</head>
<body class="bg-background text-on-background min-h-screen flex">
<!-- SideNavBar (Shared Component) -->
<aside class="h-screen w-64 fixed left-0 top-0 bg-surface-container-low dark:bg-surface-dim shadow-sm flex flex-col py-stack-lg px-stack-md transition-all duration-200 ease-in-out z-50">
<div class="mb-stack-lg px-2">
<h1 class="text-headline-md font-headline-md font-black text-primary dark:text-primary-fixed-dim">Focus</h1>
<p class="text-label-sm font-label-sm text-on-surface-variant">Productivity Workspace</p>
</div>
<nav class="flex-1 space-y-2">
<!-- Active Tab: Dashboard -->
<a class="flex items-center gap-3 px-4 py-3 text-primary font-bold bg-surface-container-highest rounded-lg transition-all duration-200" href="{{ route('home') }}">
<span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
<span class="font-label-md text-label-md">Dashboard</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all duration-200 rounded-lg" href="{{ route('tasks.index') }}">
<span class="material-symbols-outlined" data-icon="format_list_bulleted">format_list_bulleted</span>
<span class="font-label-md text-label-md">Task List</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all duration-200 rounded-lg" href="#">
<span class="material-symbols-outlined" data-icon="calendar_month">calendar_month</span>
<span class="font-label-md text-label-md">Calendar</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all duration-200 rounded-lg" href="#">
<span class="material-symbols-outlined" data-icon="person">person</span>
<span class="font-label-md text-label-md">Profile</span>
</a>
</nav>
<div class="mt-auto space-y-2 border-t border-outline-variant pt-stack-lg">
<a class="w-full bg-primary text-on-primary font-bold py-3 rounded-lg flex items-center justify-center gap-2 cursor-pointer active:scale-95 transition-transform" href="{{ route('tasks.create') }}">
<span class="material-symbols-outlined text-[20px]" data-icon="add">add</span>
<span class="font-label-md text-label-md">Create Task</span>
</button>
<a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all duration-200 rounded-lg" href="#">
<span class="material-symbols-outlined" data-icon="settings">settings</span>
<span class="font-label-md text-label-md">Settings</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all duration-200 rounded-lg" href="#">
<span class="material-symbols-outlined" data-icon="help">help</span>
<span class="font-label-md text-label-md">Help</span>
</a>
</div>
</aside>
<!-- Main Canvas -->
<main class="ml-64 flex-1">
<!-- TopNavBar (Shared Component) -->
<header class="w-full h-16 bg-surface border-b border-outline-variant flex justify-between items-center px-gutter-desktop max-w-container-max mx-auto sticky top-0 z-40">
<div class="flex items-center gap-stack-lg">
<div class="relative w-64 group">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant" data-icon="search">search</span>
<input class="w-full pl-10 pr-4 py-2 bg-surface-container-low border border-outline-variant rounded-full text-body-md focus:outline-none focus:border-primary transition-all" placeholder="Search tasks..." type="text">
</div>
</div>
<div class="flex items-center gap-6">
<div class="flex items-center gap-4">
<button class="material-symbols-outlined text-on-surface-variant hover:bg-surface-container-low p-2 rounded-full transition-colors" data-icon="notifications">notifications</button>
<button class="material-symbols-outlined text-on-surface-variant hover:bg-surface-container-low p-2 rounded-full transition-colors" data-icon="account_circle">account_circle</button>
</div>
<a  class="bg-primary text-on-primary px-6 py-2 rounded-full font-label-md text-label-md hover:bg-primary-container transition-colors active:scale-95" href="{{ route('tasks.create') }}" >Create Task</a>
</div>
</header>
<!-- Content Area -->
<div class="p-gutter-desktop max-w-container-max mx-auto">
<!-- Hero Welcoming Section -->
<section class="mb-stack-lg animate-fade-in">
<div class="flex flex-col md:flex-row justify-between items-end gap-stack-md">
<div>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Good morning, Alex</h2>
<p class="font-body-lg text-body-lg text-on-surface-variant mt-1">Here's what's happening with your workspace today.</p>
</div>
<div class="bg-surface-container rounded-xl p-stack-md flex items-center gap-4 card-elevation">
<div class="relative h-12 w-12 flex items-center justify-center">
<svg class="absolute inset-0 w-full h-full transform -rotate-90">
<circle class="text-outline-variant" cx="24" cy="24" fill="transparent" r="20" stroke="currentColor" stroke-width="4"></circle>
<circle class="text-secondary" cx="24" cy="24" fill="transparent" r="20" stroke="currentColor" stroke-dasharray="125.6" stroke-dashoffset="75.36" stroke-width="4"></circle>
</svg>
<span class="font-label-md text-label-md text-on-surface">40%</span>
</div>
<div>
<p class="font-label-md text-label-md text-on-secondary-container font-bold">Today's Progress</p>
<p class="font-body-md text-body-md text-on-surface">4 of 10 tasks completed</p>
</div>
</div>
</div>
</section>
<!-- Bento Grid Metrics & Overview -->
<div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-desktop">
<!-- Upcoming Deadlines (Large) -->
<section class="md:col-span-8 bg-white p-stack-lg rounded-xl card-elevation border border-outline-variant">
<div class="flex justify-between items-center mb-stack-lg">
<h3 class="font-headline-md text-headline-md flex items-center gap-2">
<span class="material-symbols-outlined text-error" data-icon="event_busy">event_busy</span>
                            Upcoming Deadlines
                        </h3>
<button class="text-primary font-label-md text-label-md hover:underline">View All</button>
</div>
<div class="space-y-3">
<!-- Task Item -->
<div class="flex items-center p-4 rounded-lg border border-slate-200 hover:elevation-2 transition-all group cursor-pointer">
<div class="h-10 w-10 bg-error-container rounded-lg flex items-center justify-center mr-4">
<span class="material-symbols-outlined text-error" data-icon="priority_high">priority_high</span>
</div>
<div class="flex-1">
<h4 class="font-body-lg text-body-lg font-bold">Redesign Onboarding Flow</h4>
<p class="text-label-sm text-on-surface-variant">Client: Neon Studio</p>
</div>
<div class="text-right">
<p class="text-label-md font-bold text-error">Today, 5:00 PM</p>
<span class="text-label-sm bg-error-container text-on-error-container px-2 py-0.5 rounded-full">High</span>
</div>
</div>
<!-- Task Item -->
<div class="flex items-center p-4 rounded-lg border border-slate-200 hover:elevation-2 transition-all group cursor-pointer">
<div class="h-10 w-10 bg-surface-container flex items-center justify-center mr-4 rounded-lg">
<span class="material-symbols-outlined text-primary" data-icon="description">description</span>
</div>
<div class="flex-1">
<h4 class="font-body-lg text-body-lg font-bold">Quarterly Report Draft</h4>
<p class="text-label-sm text-on-surface-variant">Internal Team</p>
</div>
<div class="text-right">
<p class="text-label-md font-bold text-on-surface">Tomorrow, 10:00 AM</p>
<span class="text-label-sm bg-surface-container-highest text-on-surface-variant px-2 py-0.5 rounded-full">Medium</span>
</div>
</div>
<!-- Task Item -->
<div class="flex items-center p-4 rounded-lg border border-slate-200 hover:elevation-2 transition-all group cursor-pointer">
<div class="h-10 w-10 bg-secondary-container flex items-center justify-center mr-4 rounded-lg">
<span class="material-symbols-outlined text-secondary" data-icon="chat">chat</span>
</div>
<div class="flex-1">
<h4 class="font-body-lg text-body-lg font-bold">Feedback Call with Stakeholders</h4>
<p class="text-label-sm text-on-surface-variant">Project: Focus 2.0</p>
</div>
<div class="text-right">
<p class="text-label-md font-bold text-on-surface">Oct 24, 2:30 PM</p>
<span class="text-label-sm bg-secondary-container text-on-secondary-fixed-variant px-2 py-0.5 rounded-full">Low</span>
</div>
</div>
</div>
</section>
<!-- Project Overview (Sidebar Grid) -->
<section class="md:col-span-4 space-y-gutter-desktop">
<!-- Stat Card 1 -->
<div class="bg-primary-container text-on-primary-container p-stack-lg rounded-xl card-elevation relative overflow-hidden group">
<div class="relative z-10">
<p class="font-label-md text-label-md opacity-80 mb-2">Active Projects</p>
<h3 class="font-headline-lg text-headline-lg font-bold">12</h3>
<div class="mt-4 flex -space-x-2">
<img class="h-8 w-8 rounded-full border-2 border-primary-container" data-alt="Close up professional headshot of a woman with short dark hair in a bright studio, wearing a minimalist white shirt, soft natural lighting and clean background." src="https://lh3.googleusercontent.com/aida-public/AB6AXuC4JLukV0gcovFUfh5bJ5neOeW2kqLeIk7wkSBaXmkD6HjhdzoOM-TGrridk8DYf7q4gHSNS_5oM-LMPx1UAbORbYTx8vjH8lPSSbZEETbpsdOaUcY7zeQw3GBCeAwDI_cglPrtWs0u2uULzAarvDe7MZ53YDAX7eF2B82M5OiGKjrURc7mC76yFYDFJSy-NEMEAryflAlFUIGswF8yl5vlABLxJAx-r37HCdBwf7KeE0ZnusA03rIQS3IW-R_kbkKYRZSLAoSBFx76">
<img class="h-8 w-8 rounded-full border-2 border-primary-container" data-alt="Close up professional headshot of a man with a friendly expression, wearing a tailored navy blazer in a modern office environment with soft bokeh background." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDrgHZicbcGXmdT3tPuAPpo-aK9BbZrOUWAXgsuxmgTC89BuIr1jHELG_g8UtcMj2XXMSRsg-1t_kRWx04hTbVWLDQh_OMEc4Vp4iJ6UsEoHLmxIKOpL-7DoZqutXYWZ3LqP1xIvmq27qxW_dnfbi_atU0mhxWK06DXtTtfsHWaX5AqEB-FRjLfe3V9_CCqEzo74wNKEU2T33FHEIwyC8L3yeRYy5kLK1u47Q7g1OmMDhk-lVJZv8Lck12xqWpyQb8GaeijXMUSWZ7v">
<div class="h-8 w-8 rounded-full border-2 border-primary-container bg-primary flex items-center justify-center text-label-sm">+4</div>
</div>
</div>
<span class="material-symbols-outlined absolute -right-4 -bottom-4 text-[120px] opacity-10 group-hover:scale-110 transition-transform" data-icon="folder_managed">folder_managed</span>
</div>
<!-- Project Snapshot List -->
<div class="bg-white p-stack-lg rounded-xl card-elevation border border-outline-variant">
<h3 class="font-headline-md text-headline-md mb-stack-lg">Project Overview</h3>
<div class="space-y-6">
<div>
<div class="flex justify-between items-center mb-2">
<span class="font-label-md text-label-md font-bold">Design System</span>
<span class="text-label-sm text-on-surface-variant">80%</span>
</div>
<div class="h-1 bg-surface-container-high rounded-full overflow-hidden">
<div class="h-full bg-secondary w-[80%]"></div>
</div>
</div>
<div>
<div class="flex justify-between items-center mb-2">
<span class="font-label-md text-label-md font-bold">Mobile App Dev</span>
<span class="text-label-sm text-on-surface-variant">45%</span>
</div>
<div class="h-1 bg-surface-container-high rounded-full overflow-hidden">
<div class="h-full bg-primary w-[45%]"></div>
</div>
</div>
<div>
<div class="flex justify-between items-center mb-2">
<span class="font-label-md text-label-md font-bold">Marketing Deck</span>
<span class="text-label-sm text-on-surface-variant">15%</span>
</div>
<div class="h-1 bg-surface-container-high rounded-full overflow-hidden">
<div class="h-full bg-tertiary-container w-[15%]"></div>
</div>
</div>
</div>
<button class="w-full mt-6 py-2 border border-outline-variant rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-colors">Manage Projects</button>
</div>
</section>
<!-- Activity Feed / Quick Actions -->
<section class="md:col-span-12 bg-white p-stack-lg rounded-xl card-elevation border border-outline-variant">
<div class="flex items-center justify-between mb-stack-lg">
<h3 class="font-headline-md text-headline-md">Recent Activity</h3>
<div class="flex gap-2">
<span class="text-label-sm bg-surface-container px-3 py-1 rounded-full text-on-surface">Last 24 hours</span>
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
<div class="flex items-start gap-3 p-3 rounded-lg hover:bg-surface-container-low transition-colors group">
<div class="w-8 h-8 rounded-full bg-secondary-container flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-secondary text-[18px]" data-icon="check_circle">check_circle</span>
</div>
<div>
<p class="text-body-md font-bold">Task Completed</p>
<p class="text-label-sm text-on-surface-variant">Landing page assets uploaded by Sarah</p>
</div>
</div>
<div class="flex items-start gap-3 p-3 rounded-lg hover:bg-surface-container-low transition-colors">
<div class="w-8 h-8 rounded-full bg-primary-container flex items-center justify-center shrink-0 text-on-primary">
<span class="material-symbols-outlined text-[18px]" data-icon="add_comment">add_comment</span>
</div>
<div>
<p class="text-body-md font-bold">New Comment</p>
<p class="text-label-sm text-on-surface-variant">James left a note on the Budget sheet</p>
</div>
</div>
<div class="flex items-start gap-3 p-3 rounded-lg hover:bg-surface-container-low transition-colors">
<div class="w-8 h-8 rounded-full bg-tertiary-fixed flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-tertiary text-[18px]" data-icon="schedule">schedule</span>
</div>
<div>
<p class="text-body-md font-bold">Meeting Moved</p>
<p class="text-label-sm text-on-surface-variant">Sync-up delayed by 30 mins</p>
</div>
</div>
<div class="flex items-start gap-3 p-3 rounded-lg hover:bg-surface-container-low transition-colors">
<div class="w-8 h-8 rounded-full bg-error-container flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-error text-[18px]" data-icon="report">report</span>
</div>
<div>
<p class="text-body-md font-bold">High Priority</p>
<p class="text-label-sm text-on-surface-variant">Bug reported on production site</p>
</div>
</div>
</div>
</section>
</div>
</div>
</main>
<!-- Micro-interaction Scripts -->
<script>
        // Simple animation on load
        document.addEventListener('DOMContentLoaded', () => {
            const items = document.querySelectorAll('.animate-fade-in');
            items.forEach((el, index) => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(10px)';
                setTimeout(() => {
                    el.style.transition = 'all 0.6s cubic-bezier(0.16, 1, 0.3, 1)';
                    el.style.opacity = '1';
                    el.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });

        // Toggle hover effect for navigation
        const navItems = document.querySelectorAll('nav a');
        navItems.forEach(item => {
            item.addEventListener('click', (e) => {
                navItems.forEach(i => {
                    i.classList.remove('text-primary', 'font-bold', 'bg-surface-container-highest');
                    i.classList.add('text-on-surface-variant');
                });
                item.classList.add('text-primary', 'font-bold', 'bg-surface-container-highest');
                item.classList.remove('text-on-surface-variant');
            });
        });
    </script>
</body></html>