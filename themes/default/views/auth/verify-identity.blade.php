<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Session Verification | {{ config('app.name','X-Host') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6C63FF;
            --primary-light: #7B74FF;
            --primary-dark: #564FD8;
            --secondary: #00D4FF;
            --secondary-dark: #00B8E0;
            --error: #ef4444;
            --success: #00C9A7;
            --warning: #f59e0b;
            --glass-bg: rgba(255, 255, 255, 0.03);
            --glass-border: rgba(255, 255, 255, 0.1);
            --text-light: #F0F4F8;
            --text-muted: #A0AEC0;
            --background-gradient: linear-gradient(135deg, 
                rgba(10, 10, 15, 0.97) 0%, 
                rgba(20, 20, 30, 0.95) 50%, 
                rgba(10, 10, 15, 0.97) 100%);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            width: 100%;
            overflow: hidden;
            position: fixed;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: 
                radial-gradient(circle at 20% 30%, rgba(108, 99, 255, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(0, 212, 255, 0.12) 0%, transparent 50%),
                url('https://f.top4top.io/p_364615hr30.jpg') no-repeat center center fixed;
            background-size: cover;
            color: var(--text-light);
            min-height: 100vh;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--background-gradient);
            z-index: 1;
        }

        .particles-js {
            position: fixed;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: 2;
            opacity: 0.8;
        }

        .verification-container {
            position: relative;
            z-index: 10;
            width: 100%;
            height: 100vh;
            max-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            overflow: hidden;
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .compact-brand-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            width: 100%;
            margin-bottom: 1.5rem;
            flex-shrink: 0;
        }

        .compact-logo-container {
            position: relative;
            margin-bottom: 0.75rem;
            display: flex;
            justify-content: center;
        }

        .compact-logo-main {
            width: 80px;
            height: 80px;
            filter: 
                drop-shadow(0 10px 20px rgba(0, 0, 0, 0.4))
                drop-shadow(0 0 40px rgba(108, 99, 255, 0.2));
        }

        .compact-logo-glow {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 100px;
            height: 100px;
            background: radial-gradient(circle, rgba(108, 99, 255, 0.2) 0%, transparent 70%);
            border-radius: 50%;
            z-index: -1;
            animation: pulse 4s ease-in-out infinite;
            filter: blur(10px);
        }

        @keyframes pulse {
            0%, 100% { opacity: 0.4; transform: translate(-50%, -50%) scale(1); }
            50% { opacity: 0.7; transform: translate(-50%, -50%) scale(1.1); }
        }

        .compact-brand-tagline {
            font-size: 0.875rem;
            font-weight: 300;
            color: var(--text-muted);
            letter-spacing: 0.5px;
            position: relative;
            padding: 0.5rem 1rem;
            background: rgba(255, 255, 255, 0.02);
            border-radius: 12px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            line-height: 1.4;
            text-align: center;
            max-width: 90%;
        }

        .compact-verification-card {
            width: 100%;
            max-width: 400px;
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(40px) saturate(200%);
            -webkit-backdrop-filter: blur(40px) saturate(200%);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 1.5rem;
            position: relative;
            overflow: hidden;
            box-shadow: 
                0 15px 40px rgba(0, 0, 0, 0.3),
                inset 0 1px 0 rgba(255, 255, 255, 0.08),
                0 0 0 1px rgba(255, 255, 255, 0.03),
                0 0 20px rgba(108, 99, 255, 0.1);
            flex-shrink: 0;
            margin-bottom: 1rem;
        }

        .compact-verification-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            z-index: 2;
        }

        .compact-header {
            text-align: center;
            margin-bottom: 1.5rem;
            position: relative;
            z-index: 3;
        }

        .compact-header h2 {
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
            letter-spacing: -0.3px;
        }

        .compact-header p {
            color: var(--text-muted);
            font-size: 0.875rem;
            font-weight: 400;
            line-height: 1.4;
            max-width: 280px;
            margin: 0 auto;
        }

        .compact-icon-container {
            text-align: center;
            margin: 1rem 0;
            position: relative;
            z-index: 3;
        }

        .compact-icon-inner {
            width: 60px;
            height: 60px;
            margin: 0 auto;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .compact-icon-ring {
            position: absolute;
            width: 100%;
            height: 100%;
            border: 1.5px solid rgba(108, 99, 255, 0.2);
            border-radius: 50%;
            animation: rotate 20s linear infinite;
        }

        .compact-icon-ring:nth-child(2) {
            width: 80%;
            height: 80%;
            border-color: rgba(0, 212, 255, 0.2);
            animation-direction: reverse;
            animation-duration: 15s;
        }

        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .compact-icon-main {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 16px;
            box-shadow: 0 5px 15px rgba(108, 99, 255, 0.3);
            position: relative;
            z-index: 2;
        }

        .compact-session-info {
            padding: 0.75rem;
            background: linear-gradient(135deg, 
                rgba(245, 158, 11, 0.08) 0%, 
                rgba(245, 158, 11, 0.04) 100%);
            border: 1px solid rgba(245, 158, 11, 0.15);
            border-radius: 10px;
            color: #fcd34d;
            font-size: 0.75rem;
            display: flex;
            align-items: flex-start;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            backdrop-filter: blur(5px);
        }

        .compact-session-info i {
            font-size: 0.875rem;
            flex-shrink: 0;
            margin-top: 0.125rem;
        }

        .compact-progress-section {
            margin: 1.5rem 0;
        }

        .compact-progress-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.75rem;
        }

        .compact-progress-title {
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--text-light);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .compact-progress-percent {
            font-size: 1rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .compact-progress-container {
            height: 6px;
            border-radius: 3px;
            background: rgba(255, 255, 255, 0.05);
            overflow: hidden;
            position: relative;
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.2);
        }

        .compact-progress-bar {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            border-radius: 3px;
            transition: width 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .compact-progress-bar::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, 
                transparent, 
                rgba(255, 255, 255, 0.3), 
                transparent);
            animation: progressShimmer 2s ease-in-out infinite;
        }

        @keyframes progressShimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        .compact-progress-steps {
            display: flex;
            justify-content: space-between;
            margin-top: 1rem;
            gap: 0.25rem;
        }

        .compact-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.375rem;
            opacity: 0.3;
            transition: all 0.3s ease;
            flex: 1;
        }

        .compact-step.active {
            opacity: 1;
        }

        .compact-step.completed {
            opacity: 1;
        }

        .compact-step-icon {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.03);
            border: 1.5px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            color: var(--text-muted);
            transition: all 0.3s ease;
        }

        .compact-step.active .compact-step-icon {
            background: rgba(108, 99, 255, 0.12);
            border-color: var(--primary);
            color: var(--primary);
            box-shadow: 0 0 10px rgba(108, 99, 255, 0.2);
        }

        .compact-step.completed .compact-step-icon {
            background: rgba(0, 201, 167, 0.12);
            border-color: var(--success);
            color: var(--success);
        }

        .compact-step-label {
            font-size: 0.65rem;
            color: var(--text-muted);
            text-align: center;
            font-weight: 500;
            transition: all 0.3s ease;
            line-height: 1.2;
        }

        .compact-step.active .compact-step-label {
            color: var(--text-light);
        }

        .compact-step.completed .compact-step-label {
            color: var(--success);
        }

        .compact-step-line {
            flex: 1;
            height: 1.5px;
            background: rgba(255, 255, 255, 0.03);
            margin-top: 12px;
            position: relative;
            overflow: hidden;
        }

        .compact-step-line::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, var(--primary), transparent);
            transition: all 0.5s ease;
        }

        .compact-step.completed .compact-step-line::after {
            left: 0;
        }

        .compact-status-message {
            text-align: center;
            margin-top: 1rem;
            min-height: 20px;
        }

        .compact-status-text {
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--text-muted);
            transition: all 0.3s ease;
            line-height: 1.3;
        }

        .compact-status-text.active {
            color: var(--primary);
        }

        .compact-status-text.completed {
            color: var(--success);
        }

        .compact-countdown {
            text-align: center;
            margin-top: 1rem;
            color: var(--text-muted);
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.375rem;
        }

        .compact-countdown-number {
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 0.95rem;
        }

        /* Responsive Design for Small Screens */
        @media (max-width: 480px) {
            .verification-container {
                padding: 0.75rem;
                justify-content: space-between;
                min-height: 100vh;
                height: auto;
                max-height: 100vh;
                overflow-y: auto;
            }
            
            .compact-brand-section {
                margin-bottom: 1rem;
                padding-top: 0.5rem;
            }
            
            .compact-logo-main {
                width: 70px;
                height: 70px;
            }
            
            .compact-logo-glow {
                width: 85px;
                height: 85px;
            }
            
            .compact-brand-tagline {
                font-size: 0.8rem;
                padding: 0.4rem 0.8rem;
                max-width: 95%;
            }
            
            .compact-verification-card {
                padding: 1.25rem;
                border-radius: 18px;
                margin-bottom: 0.5rem;
                max-width: 95%;
            }
            
            .compact-header h2 {
                font-size: 1.3rem;
                margin-bottom: 0.375rem;
            }
            
            .compact-header p {
                font-size: 0.8rem;
                max-width: 100%;
            }
            
            .compact-icon-inner {
                width: 50px;
                height: 50px;
                margin: 0.5rem auto;
            }
            
            .compact-icon-main {
                width: 30px;
                height: 30px;
                font-size: 14px;
            }
            
            .compact-session-info {
                padding: 0.625rem;
                font-size: 0.7rem;
                margin-bottom: 1.25rem;
            }
            
            .compact-session-info i {
                font-size: 0.75rem;
            }
            
            .compact-progress-section {
                margin: 1.25rem 0;
            }
            
            .compact-progress-title {
                font-size: 0.8rem;
                gap: 0.375rem;
            }
            
            .compact-progress-percent {
                font-size: 0.9rem;
            }
            
            .compact-step-icon {
                width: 22px;
                height: 22px;
                font-size: 9px;
            }
            
            .compact-step-label {
                font-size: 0.6rem;
            }
            
            .compact-status-text {
                font-size: 0.75rem;
            }
            
            .compact-countdown {
                font-size: 0.75rem;
                margin-top: 0.75rem;
            }
            
            .compact-countdown-number {
                font-size: 0.85rem;
            }
        }

        /* Extra Small Screens */
        @media (max-width: 360px) {
            .compact-logo-main {
                width: 60px;
                height: 60px;
            }
            
            .compact-logo-glow {
                width: 75px;
                height: 75px;
            }
            
            .compact-brand-tagline {
                font-size: 0.75rem;
                padding: 0.35rem 0.7rem;
            }
            
            .compact-verification-card {
                padding: 1rem;
            }
            
            .compact-header h2 {
                font-size: 1.2rem;
            }
            
            .compact-header p {
                font-size: 0.75rem;
            }
            
            .compact-session-info {
                font-size: 0.65rem;
                padding: 0.5rem;
            }
            
            .compact-progress-title {
                font-size: 0.75rem;
            }
            
            .compact-progress-percent {
                font-size: 0.85rem;
            }
            
            .compact-step-icon {
                width: 20px;
                height: 20px;
                font-size: 8px;
            }
            
            .compact-step-label {
                font-size: 0.55rem;
            }
        }

        /* Portrait Mode Optimization */
        @media (max-height: 700px) and (orientation: portrait) {
            .compact-brand-section {
                margin-bottom: 0.75rem;
            }
            
            .compact-logo-main {
                width: 65px;
                height: 65px;
            }
            
            .compact-logo-glow {
                width: 80px;
                height: 80px;
            }
            
            .compact-verification-card {
                padding: 1rem;
                margin-bottom: 0.5rem;
            }
            
            .compact-header {
                margin-bottom: 0.75rem;
            }
            
            .compact-icon-container {
                margin: 0.5rem 0;
            }
            
            .compact-session-info {
                margin-bottom: 1rem;
            }
            
            .compact-progress-section {
                margin: 1rem 0;
            }
        }

        /* Landscape Mode Optimization */
        @media (max-height: 500px) and (orientation: landscape) {
            .verification-container {
                flex-direction: row;
                gap: 1rem;
                padding: 0.5rem;
            }
            
            .compact-brand-section {
                flex: 0 0 30%;
                margin-bottom: 0;
            }
            
            .compact-verification-card {
                flex: 0 0 65%;
                margin-bottom: 0;
            }
            
            .compact-logo-main {
                width: 70px;
                height: 70px;
            }
            
            .compact-logo-glow {
                width: 85px;
                height: 85px;
            }
        }

        /* Prevent Scrolling */
        html, body {
            overflow: hidden;
            touch-action: none;
            -webkit-overflow-scrolling: none;
        }

        /* Disable text selection */
        * {
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }

        /* Allow selection for specific elements */
        .compact-brand-tagline, .compact-header p, .compact-session-info span, 
        .compact-status-text, .compact-countdown {
            -webkit-user-select: text;
            -moz-user-select: text;
            -ms-user-select: text;
            user-select: text;
        }

        /* Hide scrollbar for Chrome, Safari and Opera */
        body::-webkit-scrollbar {
            display: none;
        }

        /* Hide scrollbar for IE, Edge and Firefox */
        body {
            -ms-overflow-style: none;  /* IE and Edge */
            scrollbar-width: none;  /* Firefox */
        }
    </style>
</head>
<body>
    <!-- Particles Background -->
    <div id="particles-js" class="particles-js"></div>
    
    <div class="verification-container">
        <!-- Compact Brand Section -->
        <div class="compact-brand-section">
            <div class="compact-logo-container">
                <div class="compact-logo-glow"></div>
                <img src="https://a.top4top.io/p_3603lanrl0.png" alt="{{ config('app.name','X-Host') }}" class="compact-logo-main">
            </div>
            <div class="compact-brand-tagline">
                Secure Session Verification
            </div>
        </div>
        
        <!-- Compact Verification Card -->
        <div class="compact-verification-card">
            <!-- Header -->
            <div class="compact-header">
                <h2>Verifying Session</h2>
                <p>Please wait while we verify your identity</p>
            </div>
            
            <!-- Icon -->
            <div class="compact-icon-container">
                <div class="compact-icon-inner">
                    <div class="compact-icon-ring"></div>
                    <div class="compact-icon-ring"></div>
                    <div class="compact-icon-main">
                        <i class="fas fa-shield-check"></i>
                    </div>
                </div>
            </div>
            
            <!-- Content -->
            <div>
                <!-- Session Info -->
                <div class="compact-session-info">
                    <i class="fas fa-info-circle"></i>
                    <span>This verification ensures maximum security for your account.</span>
                </div>
                
                <!-- Progress Section -->
                <div class="compact-progress-section">
                    <div class="compact-progress-header">
                        <div class="compact-progress-title">
                            <i class="fas fa-cog fa-spin"></i>
                            <span>Verifying Session</span>
                        </div>
                        <div class="compact-progress-percent" id="progressPercent">0%</div>
                    </div>
                    
                    <div class="compact-progress-container">
                        <div class="compact-progress-bar" id="progressBar"></div>
                    </div>
                    
                    <!-- Progress Steps -->
                    <div class="compact-progress-steps">
                        <div class="compact-step active" id="step1">
                            <div class="compact-step-icon">
                                <i class="fas fa-user-check"></i>
                            </div>
                            <div class="compact-step-label">Identity</div>
                        </div>
                        
                        <div class="compact-step-line"></div>
                        
                        <div class="compact-step" id="step2">
                            <div class="compact-step-icon">
                                <i class="fas fa-fingerprint"></i>
                            </div>
                            <div class="compact-step-label">Session</div>
                        </div>
                        
                        <div class="compact-step-line"></div>
                        
                        <div class="compact-step" id="step3">
                            <div class="compact-step-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <div class="compact-step-label">Security</div>
                        </div>
                    </div>
                    
                    <!-- Status Message -->
                    <div class="compact-status-message">
                        <div class="compact-status-text" id="statusText">
                            Initializing verification...
                        </div>
                    </div>
                    
                    <!-- Countdown -->
                    <div class="compact-countdown">
                        <i class="fas fa-clock"></i>
                        <span>Redirecting in</span>
                        <span class="compact-countdown-number" id="countdown">5</span>
                        <span>s</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize particles with optimized settings for mobile
            particlesJS('particles-js', {
                particles: {
                    number: { value: 25, density: { enable: true, value_area: 800 } },
                    color: { value: ["#6C63FF", "#00D4FF", "#FFFFFF"] },
                    shape: { type: "circle" },
                    opacity: { value: 0.15, random: true, anim: { enable: false } },
                    size: { value: 1.5, random: true, anim: { enable: false } },
                    line_linked: { 
                        enable: true, 
                        distance: 150, 
                        color: "#6C63FF", 
                        opacity: 0.05, 
                        width: 1 
                    },
                    move: { 
                        enable: true, 
                        speed: 0.5, 
                        direction: "none", 
                        random: true, 
                        out_mode: "out" 
                    }
                },
                interactivity: {
                    detect_on: "canvas",
                    events: { onhover: { enable: false }, onclick: { enable: false } },
                    modes: {}
                },
                retina_detect: false // Disable for better performance
            });

            // DOM Elements
            const progressBar = document.getElementById('progressBar');
            const progressPercent = document.getElementById('progressPercent');
            const statusText = document.getElementById('statusText');
            const countdownElement = document.getElementById('countdown');
            const steps = [document.getElementById('step1'), document.getElementById('step2'), document.getElementById('step3')];

            // Variables
            let progress = 0;
            let countdown = 3; // Reduced to 3 seconds for better UX
            let currentStep = 0;
            
            // Optimized status messages for small screens
            const statusMessages = [
                "Initializing...",
                "Verifying identity...",
                "Checking session...",
                "Security scan...",
                "Finalizing...",
                "Complete! Redirecting..."
            ];
            
            // Step titles
            const stepTitles = [
                "Identity Check",
                "Session Validation", 
                "Security Scan"
            ];

            // Update progress function
            function updateProgress(value, messageIndex, stepIndex = null) {
                progress = Math.min(value, 100);
                progressBar.style.width = progress + '%';
                progressPercent.textContent = Math.round(progress) + '%';
                
                if (messageIndex !== undefined && statusMessages[messageIndex]) {
                    statusText.textContent = statusMessages[messageIndex];
                    statusText.className = 'compact-status-text active';
                }
                
                if (stepIndex !== null && stepIndex >= 0 && stepIndex < steps.length) {
                    // Mark all previous steps as completed
                    for (let i = 0; i <= stepIndex; i++) {
                        if (i < steps.length) {
                            steps[i].classList.add('completed');
                            steps[i].classList.remove('active');
                        }
                    }
                    
                    // Mark current step as active
                    if (stepIndex < steps.length - 1) {
                        steps[stepIndex + 1].classList.add('active');
                    }
                }
                
                // Special handling for completion
                if (progress >= 100) {
                    statusText.textContent = statusMessages[5];
                    statusText.className = 'compact-status-text completed';
                    
                    // Mark all steps as completed
                    steps.forEach(step => {
                        step.classList.add('completed');
                        step.classList.remove('active');
                    });
                }
            }
            
            // Start countdown
            function startCountdown() {
                countdownElement.textContent = countdown;
                
                const countdownInterval = setInterval(() => {
                    countdown--;
                    countdownElement.textContent = countdown;
                    
                    if (countdown <= 0) {
                        clearInterval(countdownInterval);
                        
                        // Submit form and redirect
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = '{{ route('verify.identity.confirm') }}';
                        form.style.display = 'none';
                        
                        const csrfToken = document.createElement('input');
                        csrfToken.type = 'hidden';
                        csrfToken.name = '_token';
                        csrfToken.value = '{{ csrf_token() }}';
                        
                        form.appendChild(csrfToken);
                        document.body.appendChild(form);
                        form.submit();
                    }
                }, 1000);
            }
            
            // Optimized verification process for better UX on small screens
            function simulateVerification() {
                // Faster process for mobile devices
                
                // Phase 1: Initialization (0-30%)
                setTimeout(() => updateProgress(30, 1, 0), 500);
                
                // Phase 2: Identity Check (30-60%)
                setTimeout(() => updateProgress(60, 2, 0), 1500);
                
                // Phase 3: Session Validation (60-85%)
                setTimeout(() => updateProgress(85, 3, 1), 2500);
                
                // Phase 4: Security Scan (85-100%)
                setTimeout(() => {
                    updateProgress(100, 4, 2);
                    startCountdown();
                }, 3500);
            }
            
            // Start the verification process automatically
            setTimeout(simulateVerification, 300);
            
            // Prevent any user interaction that might interrupt
            document.addEventListener('contextmenu', function(e) {
                e.preventDefault();
            });
            
            document.addEventListener('keydown', function(e) {
                // Prevent F5, Ctrl+R, Ctrl+Shift+R, etc.
                if (e.key === 'F5' || 
                    (e.ctrlKey && e.key === 'r') || 
                    (e.ctrlKey && e.shiftKey && e.key === 'R') ||
                    (e.metaKey && e.key === 'r')) {
                    e.preventDefault();
                }
            });
            
            // Prevent scrolling and zooming
            window.addEventListener('wheel', preventScroll, { passive: false });
            window.addEventListener('touchmove', preventScroll, { passive: false });
            window.addEventListener('touchstart', preventScroll, { passive: false });
            
            function preventScroll(e) {
                e.preventDefault();
                return false;
            }
            
            // Disable pinch zoom
            document.addEventListener('gesturestart', function(e) {
                e.preventDefault();
            });
            
            // Handle orientation changes
            window.addEventListener('orientationchange', function() {
                // Force reflow to fix layout issues
                setTimeout(function() {
                    window.scrollTo(0, 0);
                }, 100);
            });
            
            // Add visual feedback for progress
            progressBar.addEventListener('transitionend', function() {
                if (progress >= 100) {
                    progressBar.style.boxShadow = '0 0 15px rgba(0, 201, 167, 0.3)';
                }
            });
            
            // Force focus to prevent auto-zoom on iOS
            document.addEventListener('touchstart', function() {
                // Create and focus on a dummy element
                const dummyInput = document.createElement('input');
                dummyInput.setAttribute('type', 'text');
                dummyInput.style.position = 'absolute';
                dummyInput.style.opacity = '0';
                dummyInput.style.height = '0';
                dummyInput.style.fontSize = '16px'; // Prevents zoom on iOS
                document.body.appendChild(dummyInput);
                dummyInput.focus();
                setTimeout(() => {
                    document.body.removeChild(dummyInput);
                }, 100);
            }, false);
        });
    </script>
</body>
</html>