<?php include 'includes/header.php'; ?>

<style>
/* Initial page state - hide content until preloader is ready */
body {
    overflow: hidden;
}

.page-content {
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.8s ease-out, visibility 0.8s ease-out;
}

.page-content.content-ready {
    opacity: 1 !important;
    visibility: visible !important;
}

.page-loaded {
    overflow: auto !important;
}

/* Page preloader */
.page-preloader {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    transition: opacity 0.6s ease-out, visibility 0.6s ease-out;
}

.page-preloader.preloader-fade {
    opacity: 0;
    visibility: hidden;
}

.preloader-content {
    text-align: center;
    color: white;
}

.preloader-logo {
    margin-bottom: 20px;
    display: flex;
    justify-content: center;
}

.preloader-spinner {
    width: 40px;
    height: 40px;
    border: 3px solid rgba(255, 255, 255, 0.3);
    border-top: 3px solid white;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin: 0 auto;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Mobile optimizations */
@media (max-width: 768px) {
    .page-preloader {
        -webkit-transform: translateZ(0);
        transform: translateZ(0);
        -webkit-backface-visibility: hidden;
        backface-visibility: hidden;
    }
    
    .preloader-spinner {
        width: 35px;
        height: 35px;
        border-width: 2px;
    }
    
    .preloader-logo svg {
        width: 50px;
        height: 50px;
    }
    
    /* Ensure content shows properly on mobile */
    .page-content.content-ready {
        opacity: 1 !important;
        visibility: visible !important;
        display: block !important;
    }
}

/* Gradient animation for button - restore original */
@keyframes gradient-xy {
    0%, 100% { 
        transform: translate(0%, 0%) rotate(0deg);
        opacity: 0.75;
    }
    25% { 
        transform: translate(5%, 5%) rotate(90deg);
        opacity: 0.85;
    }
    50% { 
        transform: translate(0%, 10%) rotate(180deg);
        opacity: 0.75;
    }
    75% { 
        transform: translate(-5%, 5%) rotate(270deg);
        opacity: 0.85;
    }
}

/* Enhanced Get Started button */
.get-started-btn {
    position: relative;
    overflow: hidden;
}

.get-started-btn::before {
    content: '';
    position: absolute;
    top: -2px;
    left: -2px;
    right: -2px;
    bottom: -2px;
    background: linear-gradient(45deg, #ff006e, #8338ec, #3a86ff, #06ffa5, #ffbe0b, #fb5607);
    background-size: 400% 400%;
    border-radius: inherit;
    z-index: -1;
    animation: gradient-border 4s ease infinite;
    filter: blur(0.5px);
}

@keyframes gradient-border {
    0%, 100% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
}

/* Modern Get Started Button */
.modern-cta-btn {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 1rem 2.5rem;
    background: #000000;
    color: white;
    font-weight: 600;
    font-size: 1.125rem;
    border-radius: 0.75rem;
    text-decoration: none;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.15);
    border: 1px solid transparent;
    overflow: hidden;
}

.modern-cta-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: #1a1a1a;
    opacity: 0;
    transition: opacity 0.3s ease;
    z-index: -1;
}

.modern-cta-btn:hover::before {
    opacity: 1;
}

.modern-cta-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);
    border-color: rgba(255, 255, 255, 0.1);
}

.modern-cta-btn .btn-text {
    position: relative;
    z-index: 2;
    margin-right: 0.75rem;
    font-weight: 600;
}

.modern-cta-btn .btn-icon {
    position: relative;
    z-index: 2;
    width: 1.125rem;
    height: 1.125rem;
    transition: transform 0.3s ease;
}

.modern-cta-btn:hover .btn-icon {
    transform: translateX(3px);
}

/* Tool cards reveal animation */
.tool-card {
    opacity: 0;
    transform: translateY(30px) scale(0.95);
    transition: all 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
}

.tool-card.reveal-card {
    opacity: 1;
    transform: translateY(0) scale(1);
}

/* Fade in sections */
.fade-in-section {
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
}

.fade-in-section.animate-in {
    opacity: 1;
    transform: translateY(0);
}

/* Feature cards animation */
.feature-card {
    opacity: 0;
    transform: translateY(40px) scale(0.9);
    transition: all 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
    transition-delay: var(--delay, 0ms);
}

.feature-card.animate-in {
    opacity: 1;
    transform: translateY(0) scale(1);
}

/* Statistics cards animation */
.stat-card {
    opacity: 0;
    transform: translateY(50px) scale(0.8);
    transition: all 1s cubic-bezier(0.2, 0.8, 0.2, 1);
    transition-delay: var(--delay, 0ms);
}

.stat-card.animate-in {
    opacity: 1;
    transform: translateY(0) scale(1);
}

/* Timeline animation */
.step-timeline {
    opacity: 0;
    transform: translateX(-50px);
    transition: all 1s cubic-bezier(0.2, 0.8, 0.2, 1);
    transition-delay: var(--delay, 0ms);
}

.step-timeline.animate-in {
    opacity: 1;
    transform: translateX(0);
}

.step-card-left {
    transform: translateX(-30px);
    opacity: 0;
    transition: all 0.8s ease-out;
}

.step-timeline.animate-in .step-card-left {
    transform: translateX(0);
    opacity: 1;
}

.step-card-right {
    transform: translateX(30px);
    opacity: 0;
    transition: all 0.8s ease-out;
}

.step-timeline.animate-in .step-card-right {
    transform: translateX(0);
    opacity: 1;
}

.step-circle {
    transform: scale(0);
    transition: transform 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    transition-delay: 0.3s;
}

.step-timeline.animate-in .step-circle {
    transform: scale(1);
}

.step-icon-container {
    transform: scale(0) rotate(180deg);
    transition: all 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    transition-delay: 0.5s;
}

.step-timeline.animate-in .step-icon-container {
    transform: scale(1) rotate(0deg);
}

/* Testimonial cards animation */
.testimonial-card {
    opacity: 0;
    transform: translateY(60px) rotateX(15deg);
    transition: all 1s cubic-bezier(0.2, 0.8, 0.2, 1);
    transition-delay: var(--delay, 0ms);
    perspective: 1000px;
}

.testimonial-card.animate-in {
    opacity: 1;
    transform: translateY(0) rotateX(0deg);
}

/* FAQ items animation */
.faq-item {
    opacity: 0;
    transform: translateX(-40px);
    transition: all 0.6s cubic-bezier(0.2, 0.8, 0.2, 1);
    transition-delay: var(--delay, 0ms);
}

.faq-item.animate-in {
    opacity: 1;
    transform: translateX(0);
}

/* Timeline line animation */
.timeline-line {
    opacity: 0;
    transform: scaleY(0);
    transform-origin: top;
    transition: all 1.5s cubic-bezier(0.2, 0.8, 0.2, 1);
}

.timeline-line.animate-in {
    opacity: 1;
    transform: scaleY(1);
}

/* Enhanced button hover effects */
.btn-text-hover {
    color: #f0f9ff !important;
}

.btn-icon-pulse {
    animation: pulse 0.6s ease-in-out infinite alternate;
}

.btn-hover-glow {
    box-shadow: 0 0 20px rgba(59, 130, 246, 0.4) !important;
}

@keyframes pulse {
    from { transform: scale(1) translateX(1px); }
    to { transform: scale(1.1) translateX(2px); }
}

/* Icon animations */
.feature-icon {
    transition: all 0.3s ease;
}

.feature-card:hover .feature-icon {
    transform: scale(1.1) rotateY(180deg);
    color: #3b82f6;
}

/* Reveal on scroll for all elements */
.animate-fade-in {
    animation: fadeInUp 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Timeline responsive improvements */
.timeline-container {
    position: relative;
}

/* Desktop timeline */
@media (min-width: 768px) {
    .step-timeline {
        display: flex;
        align-items: center;
        margin-bottom: 6rem;
    }
    
    .step-content-left {
        width: 50%;
        padding-right: 3rem;
        text-align: right;
    }
    
    .step-content-right {
        width: 50%;
        padding-left: 3rem;
        text-align: left;
    }
    
    .step-center {
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        z-index: 10;
    }
    
    .timeline-line {
        display: block;
    }
}

/* Mobile timeline */
@media (max-width: 767px) {
    .step-timeline {
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-bottom: 4rem;
        text-align: center;
    }
    
    .step-content-left,
    .step-content-right {
        width: 100%;
        padding: 0 1rem;
        text-align: center;
        order: 2;
        margin-top: 2rem;
    }
    
    .step-center {
        order: 1;
        position: relative;
        transform: none;
        left: auto;
        margin-bottom: 1rem;
    }
    
    .timeline-line {
        display: none;
    }
    
    .step-icon-container {
        margin: 2rem auto 0;
        order: 3;
    }
}

/* Step circle improvements */
.step-circle {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 4rem;
    height: 4rem;
    border-radius: 50%;
    border: 4px solid white;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    font-size: 1.5rem;
    font-weight: bold;
    color: white;
}

/* Icon container improvements */
.step-icon-container {
    width: 8rem;
    height: 8rem;
    border-radius: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

/* Card improvements for better spacing */
.step-card-left,
.step-card-right {
    background: white;
    border-radius: 1rem;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    padding: 2rem;
    border-left: 4px solid;
}

/* Responsive improvements */
@media (max-width: 1024px) {
    .max-w-6xl {
        max-width: 100%;
        padding: 0 1rem;
    }
}

@media (max-width: 768px) {
    .grid-cols-1.md\\:grid-cols-2.lg\\:grid-cols-3 {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    
    .grid-cols-1.gap-8.sm\\:grid-cols-2.lg\\:grid-cols-4 {
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
    }
    
    .text-4xl.sm\\:text-5xl,
    .text-3xl.sm\\:text-4xl {
        font-size: 2rem;
    }
    
    .py-20 {
        padding-top: 3rem;
        padding-bottom: 3rem;
    }
}

@media (max-width: 640px) {
    .grid-cols-1.gap-8.sm\\:grid-cols-2.lg\\:grid-cols-4 {
        grid-template-columns: 1fr;
    }
    
    .px-8.py-4 {
        padding: 0.75rem 1.5rem;
    }
    
    .text-lg {
        font-size: 1rem;
    }
}
</style>

<!-- Preloader HTML - Added immediately after styles -->
<div class="page-preloader" id="pagePreloader">
    <div class="preloader-content">
        <div class="preloader-logo">
            <svg class="animate-pulse" width="60" height="60" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path>
            </svg>
        </div>
        <div class="preloader-spinner"></div>
    </div>
</div>

<!-- Main page content wrapper -->
<div class="page-content" id="pageContent" style="opacity: 0; visibility: hidden;">

<div class="text-center">
    <h1 class="text-4xl tracking-tight font-extrabold text-gray-900 sm:text-5xl md:text-6xl animate-fade-in">
        <span class="block">Professional File Tools</span>
        <span class="block text-blue-600">
            <div class="typing-container">
                <span id="typing-text">Made Simple</span><span class="typing-cursor"></span>
            </div>
        </span>
    </h1>
    <p class="mt-3 max-w-md mx-auto text-base text-gray-500 sm:text-lg md:mt-5 md:text-xl md:max-w-3xl animate-fade-in" style="animation-delay: 200ms">
        Fast, secure, and easy-to-use web tools for all your file manipulation needs.
    </p>
    <div class="mt-5 max-w-md mx-auto sm:flex sm:justify-center md:mt-8 animate-fade-in" style="animation-delay: 400ms">
        <a href="#tools" class="modern-cta-btn group">
            <span class="btn-text">Get Started</span>
            <svg class="btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 12h15"/>
            </svg>
        </a>
    </div>
</div>

<div id="tools" class="mt-16 scroll-mt-16">
    <h2 class="text-center text-3xl font-extrabold text-gray-900 animate-fade-in">Our Tools</h2>
    <div class="mt-12 grid gap-8 grid-cols-1 md:grid-cols-2 lg:grid-cols-3 max-w-6xl mx-auto">
        <!-- PNG Compression Tool Card -->
        <div class="bg-white overflow-hidden shadow-lg rounded-lg transition-transform hover:scale-105 tool-card" style="--delay: 0ms">
            <div class="p-6">
                <div class="flex items-center">
                    <!-- PNG Image Compression Icon -->
                    <div class="relative p-2 bg-blue-50 rounded-lg icon-container">
                        <svg class="h-8 w-8 text-blue-600 transform transition-all icon-svg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            <circle cx="9" cy="9" r="1" stroke="none" fill="currentColor" class="icon-circle" />
                        </svg>
                        <span class="absolute -right-1 -bottom-1 w-3 h-3 bg-blue-600 rounded-full icon-detail"></span>
                    </div>
                    <h3 class="ml-3 text-lg leading-6 font-medium text-gray-900">PNG Compression</h3>
                </div>
                <p class="mt-4 text-gray-500">Compress your PNG images without losing quality. Reduce file size for faster website load times.</p>
                <a href="/CompressBytes/tools/compress-png" class="group mt-4 inline-flex items-center justify-center px-4 py-2 bg-gradient-to-r from-blue-500 to-indigo-500 text-white text-sm font-medium rounded-md hover:from-blue-600 hover:to-indigo-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200">
                    Try Now
                    <svg class="ml-2 h-4 w-4 transform group-hover:translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                    </svg>
                </a>
            </div>
        </div>

        <!-- JPEG Compression Tool Card -->
        <div class="bg-white overflow-hidden shadow-lg rounded-lg transition-transform hover:scale-105 tool-card" style="--delay: 150ms">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="relative p-2 bg-blue-50 rounded-lg icon-container">
                        <svg class="h-8 w-8 text-blue-600 transform transition-all icon-svg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            <circle cx="9" cy="9" r="1" stroke="none" fill="currentColor" class="icon-circle" />
                        </svg>
                        <span class="absolute -right-1 -bottom-1 w-3 h-3 bg-blue-600 rounded-full icon-detail"></span>
                    </div>
                    <h3 class="ml-3 text-lg leading-6 font-medium text-gray-900">JPEG Compression</h3>
                </div>
                <p class="mt-4 text-gray-500">Compress JPEG photos with our advanced algorithm. Maintain quality while dramatically reducing file size.</p>
                <a href="/CompressBytes/tools/compress-jpeg" class="group mt-4 inline-flex items-center justify-center px-4 py-2 bg-gradient-to-r from-blue-500 to-indigo-500 text-white text-sm font-medium rounded-md hover:from-blue-600 hover:to-indigo-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200">
                    Try Now
                    <svg class="ml-2 h-4 w-4 transform group-hover:translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                    </svg>
                </a>
            </div>
        </div>
        
        <!-- Word Compression Tool Card -->
        <div class="bg-white overflow-hidden shadow-lg rounded-lg transition-transform hover:scale-105 tool-card" style="--delay: 300ms">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="relative p-2 bg-blue-50 rounded-lg icon-container">
                        <svg class="h-8 w-8 text-blue-600 transform transition-all icon-svg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            <circle cx="9" cy="9" r="1" stroke="none" fill="currentColor" class="icon-circle" />
                        </svg>
                        <span class="absolute -right-1 -bottom-1 w-3 h-3 bg-blue-600 rounded-full icon-detail"></span>
                    </div>
                    <h3 class="ml-3 text-lg leading-6 font-medium text-gray-900">Word Compression</h3>
                </div>
                <p class="mt-4 text-gray-500">Reduce the size of your Word documents for easier sharing and storage while preserving formatting and content.</p>
                <a href="/CompressBytes/tools/compress-word" class="group mt-4 inline-flex items-center justify-center px-4 py-2 bg-gradient-to-r from-blue-500 to-indigo-500 text-white text-sm font-medium rounded-md hover:from-blue-600 hover:to-indigo-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200">
                    Try Now
                    <svg class="ml-2 h-4 w-4 transform group-hover:translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                    </svg>
                </a>
            </div>
        </div>

        <!-- HTML Compression Tool Card -->
        <div class="bg-white overflow-hidden shadow-lg rounded-lg transition-transform hover:scale-105 tool-card" style="--delay: 450ms">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="relative p-2 bg-blue-50 rounded-lg icon-container">
                        <svg class="h-8 w-8 text-blue-600 transform transition-all icon-svg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                            <circle cx="12" cy="12" r="1" stroke="none" fill="currentColor" class="icon-circle" />
                        </svg>
                        <span class="absolute -right-1 -bottom-1 w-3 h-3 bg-blue-600 rounded-full icon-detail"></span>
                    </div>
                    <h3 class="ml-3 text-lg leading-6 font-medium text-gray-900">HTML CSS JS Compression</h3>
                </div>
                <p class="mt-4 text-gray-500">Minimize your HTML CSS JS files by removing whitespace, comments, and unnecessary code while maintaining functionality.</p>
                <a href="/CompressBytes/tools/compress-html-css-js" class="group mt-4 inline-flex items-center justify-center px-4 py-2 bg-gradient-to-r from-blue-500 to-indigo-500 text-white text-sm font-medium rounded-md hover:from-blue-600 hover:to-indigo-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200">
                    Try Now
                    <svg class="ml-2 h-4 w-4 transform group-hover:translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</div>


<!-- Features Section -->
<div class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl fade-in-section">
                Why Choose Our Tools?
            </h2>
            <p class="mt-4 max-w-2xl mx-auto text-xl text-gray-500 fade-in-section" style="--delay: 200ms">
                Experience the power of professional-grade file compression with enterprise-level security
            </p>
        </div>

        <div class="mt-16">
            <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
                <div class="text-center feature-card" style="--delay: 0ms">
                    <div class="mx-auto h-12 w-12 text-blue-600 feature-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h3 class="mt-4 text-lg font-medium text-gray-900">Lightning Fast</h3>
                    <p class="mt-2 text-base text-gray-500">Process files in seconds with our optimized compression algorithms</p>
                </div>

                <div class="text-center feature-card" style="--delay: 150ms">
                    <div class="mx-auto h-12 w-12 text-blue-600 feature-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <h3 class="mt-4 text-lg font-medium text-gray-900">100% Secure</h3>
                    <p class="mt-2 text-base text-gray-500">Your files are processed locally and automatically deleted after download</p>
                </div>

                <div class="text-center feature-card" style="--delay: 300ms">
                    <div class="mx-auto h-12 w-12 text-blue-600 feature-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="mt-4 text-lg font-medium text-gray-900">High Quality</h3>
                    <p class="mt-2 text-base text-gray-500">Maintain excellent quality while reducing file size up to 80%</p>
                </div>

                <div class="text-center feature-card" style="--delay: 450ms">
                    <div class="mx-auto h-12 w-12 text-blue-600 feature-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="mt-4 text-lg font-medium text-gray-900">Any Device</h3>
                    <p class="mt-2 text-base text-gray-500">Works perfectly on desktop, tablet, and mobile devices</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Section - Redesigned with dark gradient background -->
<div class="py-20 bg-gradient-to-br from-gray-900 via-blue-900 to-indigo-900 relative overflow-hidden">
    <!-- Background decorative elements -->
    <div class="absolute inset-0 bg-gradient-to-r from-blue-600/20 to-purple-600/20"></div>
    <div class="absolute top-0 left-1/4 w-72 h-72 bg-blue-500/10 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-purple-500/10 rounded-full blur-3xl"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold text-white sm:text-4xl fade-in-section">
                Trusted by Thousands
            </h2>
            <p class="mt-4 max-w-2xl mx-auto text-xl text-blue-100 fade-in-section" style="--delay: 200ms">
                Join millions of users who trust our compression tools
            </p>
        </div>

        <div class="mt-16">
            <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
                <div class="text-center stat-card group" style="--delay: 0ms">
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 border border-white/20 hover:bg-white/20 transition-all duration-300">
                        <div class="text-5xl font-bold text-white counter" data-target="2847">0</div>
                        <div class="text-sm font-medium text-blue-200 mt-3 uppercase tracking-wide">Files Compressed Today</div>
                    </div>
                </div>
                <div class="text-center stat-card group" style="--delay: 150ms">
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 border border-white/20 hover:bg-white/20 transition-all duration-300">
                        <div class="text-5xl font-bold text-white counter" data-target="99">0</div>
                        <div class="text-sm font-medium text-blue-200 mt-3 uppercase tracking-wide">% Uptime Guarantee</div>
                    </div>
                </div>
                <div class="text-center stat-card group" style="--delay: 300ms">
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 border border-white/20 hover:bg-white/20 transition-all duration-300">
                        <div class="text-5xl font-bold text-white counter" data-target="156789">0</div>
                        <div class="text-sm font-medium text-blue-200 mt-3 uppercase tracking-wide">Happy Users</div>
                    </div>
                </div>
                <div class="text-center stat-card group" style="--delay: 450ms">
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 border border-white/20 hover:bg-white/20 transition-all duration-300">
                        <div class="text-5xl font-bold text-white counter" data-target="85">0</div>
                        <div class="text-sm font-medium text-blue-200 mt-3 uppercase tracking-wide">Average Size Reduction</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- How It Works Section - Redesigned with better alignment -->
<div class="py-20 bg-gradient-to-b from-slate-50 to-white">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="inline-block px-4 py-2 rounded-full bg-blue-100 text-blue-600 text-sm font-semibold uppercase tracking-wide fade-in-section">Process</span>
            <h2 class="mt-4 text-4xl font-extrabold text-gray-900 sm:text-5xl fade-in-section" style="--delay: 100ms">
                How It Works
            </h2>
            <p class="mt-6 max-w-2xl mx-auto text-xl text-gray-600 fade-in-section" style="--delay: 200ms">
                Three simple steps to compress your files like a pro
            </p>
        </div>

        <div class="timeline-container relative">
            <!-- Timeline line - only visible on desktop -->
            <div class="timeline-line absolute left-1/2 transform -translate-x-1/2 w-0.5 h-full bg-gradient-to-b from-blue-500 via-indigo-500 to-purple-500 hidden md:block"></div>
            
            <div class="space-y-8 md:space-y-24">
                <!-- Step 1 -->
                <div class="step-timeline" style="--delay: 0ms">
                    <div class="step-content-left">
                        <div class="step-card-left border-blue-500">
                            <h3 class="text-2xl font-bold text-gray-900 mb-4">Upload Your File</h3>
                            <p class="text-gray-600 text-lg leading-relaxed">Drag and drop or click to select your PNG, JPEG, or Word document. Our secure upload ensures your data stays protected.</p>
                        </div>
                    </div>
                    
                    <div class="step-center">
                        <div class="step-circle bg-gradient-to-br from-blue-500 to-indigo-600">
                            <span>1</span>
                        </div>
                    </div>
                    
                    <div class="step-content-right md:hidden">
                        <div class="step-icon-container bg-gradient-to-br from-blue-100 to-indigo-100">
                            <svg class="w-16 h-16 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                            </svg>
                        </div>
                    </div>
                    
                    <div class="step-content-right hidden md:block">
                        <div class="step-icon-container bg-gradient-to-br from-blue-100 to-indigo-100">
                            <svg class="w-16 h-16 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="step-timeline" style="--delay: 200ms">
                    <div class="step-content-left hidden md:block">
                        <div class="step-icon-container bg-gradient-to-br from-indigo-100 to-purple-100 ml-auto">
                            <svg class="w-16 h-16 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                    </div>
                    
                    <div class="step-center">
                        <div class="step-circle bg-gradient-to-br from-indigo-500 to-purple-600">
                            <span>2</span>
                        </div>
                    </div>
                    
                    <div class="step-content-right">
                        <div class="step-card-right border-indigo-500">
                            <h3 class="text-2xl font-bold text-gray-900 mb-4">Smart Compression</h3>
                            <p class="text-gray-600 text-lg leading-relaxed">Our AI-powered algorithms analyze your file and apply the optimal compression technique while preserving quality.</p>
                        </div>
                    </div>
                    
                    <div class="step-content-left md:hidden">
                        <div class="step-icon-container bg-gradient-to-br from-indigo-100 to-purple-100">
                            <svg class="w-16 h-16 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="step-timeline" style="--delay: 400ms">
                    <div class="step-content-left">
                        <div class="step-card-left border-purple-500">
                            <h3 class="text-2xl font-bold text-gray-900 mb-4">Download Result</h3>
                            <p class="text-gray-600 text-lg leading-relaxed">Get your compressed file instantly with significant size reduction. Files are automatically deleted for your privacy.</p>
                        </div>
                    </div>
                    
                    <div class="step-center">
                        <div class="step-circle bg-gradient-to-br from-purple-500 to-pink-600">
                            <span>3</span>
                        </div>
                    </div>
                    
                    <div class="step-content-right">
                        <div class="step-icon-container bg-gradient-to-br from-purple-100 to-pink-100">
                            <svg class="w-16 h-16 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Testimonials Section - Redesigned with compact and stylish layout -->
<div class="py-16 bg-white relative">
    <div class="absolute inset-0 bg-gradient-to-r from-blue-50/30 to-indigo-50/30"></div>
    <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="inline-block px-3 py-1 rounded-full bg-gradient-to-r from-blue-100 to-indigo-100 text-blue-700 text-xs font-semibold uppercase tracking-wide fade-in-section">Reviews</span>
            <h2 class="mt-3 text-3xl font-extrabold text-gray-900 sm:text-4xl fade-in-section" style="--delay: 100ms">
                Loved by Professionals
            </h2>
            <p class="mt-4 max-w-xl mx-auto text-lg text-gray-600 fade-in-section" style="--delay: 200ms">
                See what our users say about their experience
            </p>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div class="testimonial-card group" style="--delay: 0ms">
                <div class="bg-white rounded-2xl shadow-md p-6 border border-gray-100 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-16 h-16 bg-gradient-to-br from-blue-400/10 to-indigo-400/10 rounded-bl-2xl"></div>
                    
                    <!-- Compact Header -->
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center shadow-md">
                            <span class="text-white font-bold text-sm">SM</span>
                        </div>
                        <div class="ml-3">
                            <h4 class="font-bold text-gray-900 text-base">Aryan Verma</h4>
                            <p class="text-blue-600 text-sm font-medium">Senior Web Designer</p>
                        </div>
                    </div>
                    
                    <!-- Compact Stars -->
                    <div class="flex text-yellow-400 mb-3">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    </div>
                    
                    <!-- Compact Quote -->
                    <blockquote class="text-gray-700 text-base leading-relaxed">
                        "Revolutionized my workflow! Fast compression without quality loss. The speed is incredible!"
                    </blockquote>
                </div>
            </div>

            <div class="testimonial-card group" style="--delay: 150ms">
                <div class="bg-white rounded-2xl shadow-md p-6 border border-gray-100 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-16 h-16 bg-gradient-to-br from-indigo-400/10 to-purple-400/10 rounded-bl-2xl"></div>
                    
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-md">
                            <span class="text-white font-bold text-sm">DJ</span>
                        </div>
                        <div class="ml-3">
                            <h4 class="font-bold text-gray-900 text-base">David Johnson</h4>
                            <p class="text-indigo-600 text-sm font-medium">Professional Photographer</p>
                        </div>
                    </div>
                    
                    <div class="flex text-yellow-400 mb-3">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    </div>
                    
                    <!-- Compact Quote -->
                    <blockquote class="text-gray-700 text-base leading-relaxed">
                        "Maintains stunning quality while reducing sizes by 80%. Perfect for my portfolio website!"
                    </blockquote>
                </div>
            </div>

            <div class="testimonial-card group" style="--delay: 300ms">
                <div class="bg-white rounded-2xl shadow-md p-6 border border-gray-100 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-16 h-16 bg-gradient-to-br from-purple-400/10 to-pink-400/10 rounded-bl-2xl"></div>
                    
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-600 rounded-xl flex items-center justify-center shadow-md">
                            <span class="text-white font-bold text-sm">EC</span>
                        </div>
                        <div class="ml-3">
                            <h4 class="font-bold text-gray-900 text-base">Dev Mishra</h4>
                            <p class="text-purple-600 text-sm font-medium">Content Creator</p>
                        </div>
                    </div>
                    
                    <div class="flex text-yellow-400 mb-3">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    </div>
                    
                    <!-- Compact Quote -->
                    <blockquote class="text-gray-700 text-base leading-relaxed">
                        "Perfect for social media content! Fast compression saves me hours processing hundreds of images weekly."
                    </blockquote>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FAQ Section - Redesigned with accordion style -->
<div class="py-20 bg-gradient-to-br from-gray-50 to-blue-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="inline-block px-4 py-2 rounded-full bg-gradient-to-r from-orange-100 to-red-100 text-orange-700 text-sm font-semibold uppercase tracking-wide fade-in-section">Support</span>
            <h2 class="mt-4 text-4xl font-extrabold text-gray-900 sm:text-5xl fade-in-section" style="--delay: 100ms">
                Got Questions?
            </h2>
            <p class="mt-6 max-w-2xl mx-auto text-xl text-gray-600 fade-in-section" style="--delay: 200ms">
                Everything you need to know about our compression tools
            </p>
        </div>

        <div class="space-y-4">
            <div class="faq-item bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden" style="--delay: 0ms">
                <button class="w-full text-left p-8 hover:bg-gray-50 transition-colors faq-question">
                    <div class="flex justify-between items-center">
                        <h3 class="text-xl font-semibold text-gray-900 pr-8">Is my data secure when using your compression tools?</h3>
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-blue-600 transform transition-transform faq-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 text-gray-600 text-lg leading-relaxed faq-answer" style="display: none;">
                        Absolutely! Your privacy and security are our top priorities. All files are processed on secure servers with end-to-end encryption. Files are automatically deleted within 1 hour after processing, and we never store, access, or share your personal data with third parties.
                    </div>
                </button>
            </div>

            <div class="faq-item bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden" style="--delay: 150ms">
                <button class="w-full text-left p-8 hover:bg-gray-50 transition-colors faq-question">
                    <div class="flex justify-between items-center">
                        <h3 class="text-xl font-semibold text-gray-900 pr-8">What file formats do you support?</h3>
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-blue-600 transform transition-transform faq-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 text-gray-600 text-lg leading-relaxed faq-answer" style="display: none;">
                        We currently support PNG, JPEG/JPG, and Microsoft Word documents (.docx). Our algorithms are specifically optimized for each format to ensure maximum compression while maintaining quality. We're actively working on adding support for PDF, GIF, WebP, and more formats in the coming months.
                    </div>
                </button>
            </div>

            <div class="faq-item bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden" style="--delay: 300ms">
                <button class="w-full text-left p-8 hover:bg-gray-50 transition-colors faq-question">
                    <div class="flex justify-between items-center">
                        <h3 class="text-xl font-semibold text-gray-900 pr-8">Is there a file size limit?</h3>
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-blue-600 transform transition-transform faq-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 text-gray-600 text-lg leading-relaxed faq-answer" style="display: none;">
                        Yes, for optimal performance and user experience, we have a 50MB limit per file for free users. This covers 99% of common use cases including high-resolution photos and document files. For larger files or bulk processing needs, we offer premium plans with higher limits and additional features.
                    </div>
                </button>
            </div>

            <div class="faq-item bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden" style="--delay: 450ms">
                <button class="w-full text-left p-8 hover:bg-gray-50 transition-colors faq-question">
                    <div class="flex justify-between items-center">
                        <h3 class="text-xl font-semibold text-gray-900 pr-8">Do I need to create an account?</h3>
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-blue-600 transform transition-transform faq-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 text-gray-600 text-lg leading-relaxed faq-answer" style="display: none;">
                        Not at all! Our compression tools work instantly without any registration or account creation. Simply visit our website, upload your file, and download the compressed result. No emails, passwords, or personal information required. It's completely hassle-free!
                    </div                </button>
            </div>
        </div>
    </div>
</div>

</div> <!-- End page-content wrapper -->

<?php include 'includes/footer.php'; ?>

<script>
// Immediate preloader setup - before DOM ready
(function() {
    // Ensure preloader is visible immediately
    const preloader = document.getElementById('pagePreloader');
    const pageContent = document.getElementById('pageContent');
    
    if (preloader && pageContent) {
        // Force preloader to be visible
        preloader.style.display = 'flex';
        preloader.style.opacity = '1';
        preloader.style.visibility = 'visible';
        preloader.style.zIndex = '9999';
        
        // Ensure content is hidden with inline styles
        pageContent.style.opacity = '0';
        pageContent.style.visibility = 'hidden';
        pageContent.style.display = 'block';
    }
})();

document.querySelector('a[href="#tools"]').addEventListener('click', function(e) {
    e.preventDefault();
    document.querySelector('#tools').scrollIntoView({ 
        behavior: 'smooth',
        block: 'start'
    });
});

// Replace the typing animation with smooth fade transitions
const phrases = [
   
    "Done Quickly", 
    "Just Perfect",
    "Built Smarter",
    "Made for You",
];

const typingTextElement = document.getElementById('typing-text');
let phraseIndex = 0;

// Timing for the transitions
const displayDuration = 3000;   // How long each phrase displays
const fadeTransition = 800;     // Transition speed for fading in/out

function sleep(ms) {
    return new Promise(resolve => setTimeout(resolve, ms));
}

// Create CSS transitions for smooth fading
function setupTransitions() {
    typingTextElement.style.transition = `opacity ${fadeTransition}ms ease-in-out`;
}

async function phraseFadeAnimation() {
    setupTransitions();
    
    while (true) {
        // Get the current phrase
        const currentPhrase = phrases[phraseIndex];
        
        // Fade out current text
        typingTextElement.style.opacity = "0";
        await sleep(fadeTransition);
        
        // Change text while invisible
        typingTextElement.textContent = currentPhrase;
        
        // Fade in new text
        typingTextElement.style.opacity = "1";
        
        // Wait while phrase is displayed
        await sleep(displayDuration);
        
        // Move to next phrase
        phraseIndex = (phraseIndex + 1) % phrases.length;
    }
}

// Start the animation when page is loaded
document.addEventListener('DOMContentLoaded', function() {
    const preloader = document.getElementById('pagePreloader');
    const pageContent = document.getElementById('pageContent');
    
    // Mobile-specific timing adjustments
    const isMobile = window.innerWidth <= 768;
    const minLoadTime = isMobile ? 300 : 200; // Reduced minimum load time
    const startTime = Date.now();
    
    function hidePreloader() {
        const elapsed = Date.now() - startTime;
        const remainingTime = Math.max(0, minLoadTime - elapsed);
        
        setTimeout(() => {
            if (preloader) {
                preloader.classList.add('preloader-fade');
                
                setTimeout(() => {
                    // Remove preloader
                    if (preloader.parentNode) {
                        preloader.remove();
                    }
                    
                    // Show page content with multiple methods to ensure visibility
                    if (pageContent) {
                        pageContent.classList.add('content-ready');
                        pageContent.style.opacity = '1';
                        pageContent.style.visibility = 'visible';
                        pageContent.style.display = 'block';
                        
                        // Force reflow
                        pageContent.offsetHeight;
                    }
                    
                    // Restore body overflow
                    document.body.classList.add('page-loaded');
                    document.body.style.overflow = 'auto';
                    
                    // Start animations
                    setTimeout(() => {
                        animatePageContent();
                    }, 50); // Reduced animation start delay
                    
                }, 300); // Reduced fade duration from 600 to 300
            } else {
                // Fallback if preloader doesn't exist
                if (pageContent) {
                    pageContent.style.opacity = '1';
                    pageContent.style.visibility = 'visible';
                    pageContent.style.display = 'block';
                }
                document.body.style.overflow = 'auto';
                animatePageContent();
            }
        }, remainingTime);
    }
    
    // Multiple triggers to ensure content shows
    let preloaderHidden = false;
    
    function triggerHidePreloader() {
        if (!preloaderHidden) {
            preloaderHidden = true;
            hidePreloader();
        }
    }
    
    // Check document ready state
    if (document.readyState === 'complete') {
        triggerHidePreloader();
    } else {
        // Wait for window load event
        window.addEventListener('load', () => {
            triggerHidePreloader();
        });
        
        // Fallback timeout for mobile devices (reduced)
        setTimeout(() => {
            triggerHidePreloader();
        }, 1000); // Reduced from 3000 to 1000
    }
    
    function animatePageContent() {
        // Apply smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                if (targetId !== '#') {
                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        targetElement.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                }
            });
        });

        // Fix Get Started button animation and apply enhanced animations
        const getStartedBtn = document.querySelector('a[href="#tools"]');
        if (getStartedBtn) {
            // Add smooth scroll behavior
            getStartedBtn.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector('#tools');
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
            
            // Simple hover effects for black button
            getStartedBtn.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-3px)';
                this.style.boxShadow = '0 12px 35px rgba(0, 0, 0, 0.35)';
            });
            
            getStartedBtn.addEventListener('mouseleave', function() {
                this.style.transform = '';
                this.style.boxShadow = '';
            });
        }
        
        // Hero section enhanced sequential cascade animation with spring effect
        const heroElements = [
            document.querySelector('h1 > span:first-child'), // First title line
            document.querySelector('.typing-container'),     // Typing text container
            document.querySelector('h1 + p'),                // Subtitle paragraph
            document.querySelector('h1 ~ div')               // CTA button container
        ];
        
        heroElements.forEach((el, index) => {
            if (!el) return;
            
            // Apply initial invisible state with improved positioning
            el.style.opacity = '0';
            el.style.transform = 'translateY(40px) scale(0.96)';
            el.style.transitionProperty = 'opacity, transform';
            el.style.transitionDuration = '1s'; // Reduced from 1.2s
            el.style.transitionTimingFunction = 'cubic-bezier(0.2, 0.8, 0.2, 1.0)'; // Spring-like motion
            el.style.transitionDelay = `${index * 0.12}s`; // Reduced from 0.18s
            
            // Force browser to acknowledge the initial state before animating
            setTimeout(() => {
                el.style.opacity = '1';
                el.style.transform = 'translateY(0) scale(1)';
            }, 30 + (index * 20)); // Reduced delay
        });
        
        // Start the typing animation after hero reveal
        setTimeout(() => {
            phraseFadeAnimation();
        }, isMobile ? 800 : 1000); // Reduced from 1200/1600 to 800/1000

        // Enhance tool cards reveal with instant animation
        const toolCards = document.querySelectorAll('.tool-card');
        toolCards.forEach((card) => {
            // Set transform origin for better animation
            card.style.transformOrigin = 'center bottom';
            
            // Remove delay attributes from HTML
            card.removeAttribute('style');
            
            // Apply the reveal class immediately (no delay)
            // Using requestAnimationFrame to ensure DOM has time to process initial state
            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    card.classList.add('reveal-card');
                });
            });
            
            // Keep the hover effect handlers
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px)';
                this.style.boxShadow = '0 20px 30px -10px rgba(0, 0, 0, 0.15), 0 0 0 1px rgba(59, 130, 246, 0.1)';
                const iconContainer = this.querySelector('.icon-container');
                if (iconContainer) {
                    iconContainer.style.backgroundColor = '#EBF5FF';
                    iconContainer.style.transform = 'scale(1.1)';
                    iconContainer.style.boxShadow = '0 0 0 0.5px #3b82f6, 0 0 15px rgba(59, 130, 246, 0.3)';
                }
                const tryNowBtn = this.querySelector('a.group');
                if (tryNowBtn) {
                    tryNowBtn.style.transform = 'translateY(-2px)';
                    tryNowBtn.style.boxShadow = '0 7px 14px -3px rgba(59, 130, 246, 0.3)';
                    tryNowBtn.style.backgroundImage = 'linear-gradient(to right, #3b82f6, #4f46e5)';
                }
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = '';
                this.style.boxShadow = '';
                const iconContainer = this.querySelector('.icon-container');
                if (iconContainer) {
                    iconContainer.style.backgroundColor = '';
                    iconContainer.style.transform = '';
                    iconContainer.style.boxShadow = '';
                }
                const tryNowBtn = this.querySelector('a.group');
                if (tryNowBtn) {
                    tryNowBtn.style.transform = '';
                    tryNowBtn.style.boxShadow = '';
                    tryNowBtn.style.backgroundImage = '';
                }
            });
        });
    }
});

// Add FAQ functionality
document.querySelectorAll('.faq-question').forEach(button => {
    button.addEventListener('click', () => {
        const answer = button.querySelector('.faq-answer');
        const icon = button.querySelector('.faq-icon');
        const isOpen = answer.style.display === 'block';
        
        // Close all other FAQs
        document.querySelectorAll('.faq-answer').forEach(a => a.style.display = 'none');
        document.querySelectorAll('.faq-icon').forEach(i => i.style.transform = 'rotate(0deg)');
        
        // Toggle current FAQ
        if (!isOpen) {
            answer.style.display = 'block';
            icon.style.transform = 'rotate(180deg)';
        }
    });
});

// Enhanced intersection observer for all animated elements
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('animate-in');
        }
    });
}, observerOptions);

// Enhanced intersection observer for timeline
const timelineObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            // Animate timeline line first
            const timelineLine = entry.target.querySelector('.timeline-line');
            if (timelineLine) {
                timelineLine.classList.add('animate-in');
            }
            
            // Then animate each step with staggered delay
            const steps = entry.target.querySelectorAll('.step-timeline');
            steps.forEach((step, index) => {
                setTimeout(() => {
                    step.classList.add('animate-in');
                }, index * 200);
            });
        }
    });
}, { threshold: 0.2 });

// Observe all sections for animation
document.querySelectorAll('.fade-in-section, .feature-card, .stat-card, .testimonial-card, .faq-item').forEach(el => {
    observer.observe(el);
});

// Observe timeline section
const timelineSection = document.querySelector('.py-20.bg-gradient-to-b.from-slate-50');
if (timelineSection) {
    timelineObserver.observe(timelineSection);
}

// Enhanced counter animation with proper formatting
function animateCounter(element) {
    const target = parseInt(element.dataset.target);
    const duration = 2000;
    const start = Date.now();
    
    function updateCounter() {
        const elapsed = Date.now() - start;
        const progress = Math.min(elapsed / duration, 1);
        
        // Use easing function for smoother animation
        const easedProgress = 1 - Math.pow(1 - progress, 3);
        const current = Math.floor(easedProgress * target);
        
        // Format large numbers with commas
        if (target >= 100000) {
            element.textContent = current.toLocaleString();
        } else if (target >= 1000) {
            element.textContent = current.toLocaleString();
        } else {
            element.textContent = current.toString();
        }
        
        if (progress < 1) {
            requestAnimationFrame(updateCounter);
        } else {
            // Handle special formatting for certain values
            if (target === 99) {
                element.textContent = '99.9';
            } else if (target >= 100000) {
               
                element.textContent = target.toLocaleString();
            } else {
                element.textContent = target.toString();
            }
        }
    }
    
    updateCounter();
}

// Add intersection observer for statistics
const statsObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const counters = entry.target.querySelectorAll('.counter');
            counters.forEach(counter => {
                if (!counter.classList.contains('animated')) {
                    counter.classList.add('animated');
                    animateCounter(counter);
                }
            });
        }
    });
}, { threshold: 0.5 });

// Observe statistics section
const statsSection = document.querySelector('.py-20.bg-gradient-to-br.from-gray-900');
if (statsSection) {
    statsObserver.observe(statsSection);
}
</script>
