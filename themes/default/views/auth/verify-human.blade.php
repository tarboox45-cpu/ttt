<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>X-Host | Human Verification</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6366F1;
            --primary-dark: #4F46E5;
            --secondary: #1F2937;
            --accent: #06B6D4;
            --dark: #0F172A;
            --darker: #0A0F1C;
            --text: #F8FAFC;
            --text-secondary: #94A3B8;
            --card-bg: rgba(30, 41, 59, 0.95);
            --card-border: rgba(99, 102, 241, 0.3);
            --success: #10B981;
            --gradient: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--text);
            min-height: 100vh;
            background: url('https://f.top4top.io/p_364615hr30.jpg') center/cover no-repeat fixed;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                135deg,
                rgba(10, 15, 28, 0.85) 0%,
                rgba(15, 23, 42, 0.90) 100%
            );
            z-index: 1;
        }

        .container {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 500px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        /* Logo Section */
        .logo-container {
            text-align: center;
            margin-bottom: 30px;
            animation: fadeIn 0.8s ease-out;
        }

        .logo-img {
            width: 200px;
            height: auto;
            filter: drop-shadow(0 4px 20px rgba(0, 0, 0, 0.4));
            transition: transform 0.3s ease;
        }

        .logo-img:hover {
            transform: scale(1.05);
        }

        .logo-subtitle {
            font-size: 0.9rem;
            color: var(--text-secondary);
            letter-spacing: 6px;
            margin-top: 15px;
            text-transform: uppercase;
            font-weight: 500;
        }

        /* Main Card */
        .main-card {
            background: var(--card-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--card-border);
            border-radius: 20px;
            padding: 30px;
            width: 100%;
            text-align: center;
            box-shadow: 
                0 20px 60px rgba(0, 0, 0, 0.4),
                inset 0 1px 0 rgba(255, 255, 255, 0.1);
            animation: slideUp 0.8s ease-out 0.2s both;
        }

        /* Title */
        .main-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 15px;
            background: linear-gradient(90deg, var(--text) 0%, var(--text-secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Description */
        .description {
            color: var(--text-secondary);
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        /* Divider */
        .divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--primary), transparent);
            margin: 20px 0;
            opacity: 0.4;
        }

        /* Security Container */
        .security-container {
            margin: 25px 0;
        }

        /* Security Message */
        .security-message {
            background: rgba(30, 41, 59, 0.7);
            border: 1px solid rgba(99, 102, 241, 0.25);
            border-radius: 12px;
            padding: 15px;
            color: var(--text-secondary);
            font-size: 0.9rem;
            text-align: center;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }

        .security-message.verified {
            background: rgba(16, 185, 129, 0.15);
            border-color: var(--success);
            color: var(--success);
        }

        /* Verification Container */
        .verification-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 80px;
            margin: 20px 0;
        }

        #cf-turnstile-single {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 
                0 10px 30px rgba(0, 0, 0, 0.3),
                0 0 0 1px rgba(99, 102, 241, 0.1);
            max-width: 100%;
        }

        /* Features Grid - Hidden on Mobile */
        .features-grid {
            display: none;
        }

        /* Status Indicator */
        .status-indicator {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
            padding: 12px;
            border-radius: 10px;
            background: rgba(30, 41, 59, 0.5);
            border: 1px solid rgba(99, 102, 241, 0.2);
            font-size: 0.85rem;
            color: var(--text-secondary);
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--text-secondary);
            animation: pulse 2s infinite;
        }

        .status-dot.verified {
            background: var(--success);
            animation: none;
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 0.5;
                transform: scale(1);
            }
            50% {
                opacity: 1;
                transform: scale(1.1);
            }
        }

        /* Desktop Optimizations */
        @media (min-width: 768px) {
            .container {
                max-width: 800px;
            }
            
            .logo-img {
                width: 250px;
            }
            
            .logo-subtitle {
                font-size: 1.1rem;
                letter-spacing: 8px;
            }
            
            .main-card {
                padding: 40px;
                border-radius: 24px;
            }
            
            .main-title {
                font-size: 2.2rem;
            }
            
            .description {
                font-size: 1.1rem;
            }
            
            /* Show Features Grid on Desktop */
            .features-grid {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
                margin: 30px 0;
            }
            
            .feature-item {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 15px;
                background: rgba(30, 41, 59, 0.5);
                border: 1px solid rgba(99, 102, 241, 0.15);
                border-radius: 12px;
                text-align: left;
                transition: all 0.3s ease;
            }
            
            .feature-item:hover {
                background: rgba(99, 102, 241, 0.15);
                transform: translateY(-2px);
            }
            
            .feature-icon {
                width: 40px;
                height: 40px;
                background: var(--gradient);
                border-radius: 10px;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-size: 1.2rem;
            }
            
            .feature-text h4 {
                font-size: 0.95rem;
                font-weight: 600;
                margin-bottom: 3px;
            }
            
            .feature-text p {
                font-size: 0.8rem;
                color: var(--text-secondary);
            }
        }

        @media (min-width: 1024px) {
            .container {
                max-width: 1000px;
                flex-direction: row;
                gap: 50px;
                align-items: center;
                justify-content: space-between;
            }
            
            .logo-container {
                flex: 1;
                margin-bottom: 0;
            }
            
            .logo-img {
                width: 300px;
            }
            
            .main-card {
                flex: 1;
                max-width: 500px;
            }
            
            .features-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
            }
        }

        /* Very Small Screens */
        @media (max-height: 600px) {
            .logo-container {
                margin-bottom: 15px;
            }
            
            .logo-img {
                width: 150px;
            }
            
            .main-card {
                padding: 20px;
            }
            
            .main-title {
                font-size: 1.5rem;
            }
            
            .description {
                font-size: 0.85rem;
                margin-bottom: 15px;
            }
            
            .security-message {
                padding: 12px;
                font-size: 0.85rem;
            }
        }

        @media (max-width: 360px) {
            body {
                padding: 10px;
            }
            
            .main-card {
                padding: 20px 15px;
            }
            
            .logo-subtitle {
                font-size: 0.8rem;
                letter-spacing: 4px;
            }
            
            .main-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Logo Section -->
        <div class="logo-container">
            <img src="https://a.top4top.io/p_3603lanrl0.png" alt="X-Host Logo" class="logo-img">
            <div class="logo-subtitle">ENTERPRISE SOLUTIONS</div>
        </div>
        
        <!-- Main Card -->
        <div class="main-card">
            <h1 class="main-title">Human Verification</h1>
            
            <p class="description">
                Complete the security check to access your server dashboard.<br>
                This protects your account from automated attacks.
            </p>
            
            <div class="divider"></div>
            
            <!-- Security Container -->
            <div class="security-container">
                <!-- Security Message -->
                <div class="security-message" id="securityMessage">
                    <span>This quick verification ensures the security of your server access</span>
                </div>
                
                <!-- Cloudflare Turnstile Verification -->
                <div class="verification-container">
                    <div id="cf-turnstile-single"></div>
                </div>
                
                <!-- Status Indicator -->
                <div class="status-indicator" id="statusIndicator">
                    <div class="status-dot" id="statusDot"></div>
                    <span id="statusText">Verification required</span>
                </div>
            </div>
            
            <!-- Features Grid - Only visible on desktop -->
            <div class="features-grid">
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div class="feature-text">
                        <h4>DDoS Protection</h4>
                        <p>Advanced security layers</p>
                    </div>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="feature-text">
                        <h4>99.9% Uptime</h4>
                        <p>Guaranteed availability</p>
                    </div>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-database"></i>
                    </div>
                    <div class="feature-text">
                        <h4>NVMe Storage</h4>
                        <p>High-speed performance</p>
                    </div>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <div class="feature-text">
                        <h4>24/7 Support</h4>
                        <p>Expert assistance</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Turnstile API Keys
        const SITE_KEY = '0x4AAAAAAB765kK9YzJHO7ni';
        const SECRET_KEY = '0x4AAAAAAB765p_NvaZU2E4owQrf5uHaTcA';
        
        // State Management
        let verificationInProgress = false;
        let verificationCompleted = false;
        
        // Handle Turnstile Verification
        function onTurnstileOk(token) {
            if (verificationInProgress || verificationCompleted) return;
            verificationInProgress = true;
            
            // Update UI
            const securityMessage = document.getElementById('securityMessage');
            const statusDot = document.getElementById('statusDot');
            const statusText = document.getElementById('statusText');
            
            securityMessage.classList.add('verified');
            securityMessage.innerHTML = '<span>✓ Security verification completed successfully</span>';
            
            statusDot.classList.add('verified');
            statusDot.style.animation = 'none';
            statusText.textContent = 'Verification complete - Redirecting...';
            
            // Verify token with server and redirect
            verifyTokenWithServer(token);
        }
        
        // Server Token Verification
        async function verifyTokenWithServer(token) {
            try {
                const response = await fetch('/verify-turnstile', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ token: token })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    verificationCompleted = true;
                    setTimeout(() => { 
                        window.location.href = "{{ route('login') }}?verified=1&token=" + token; 
                    }, 1500);
                } else {
                    // Reset on failure
                    verificationInProgress = false;
                    resetVerification();
                    setTimeout(() => { 
                        alert('Verification failed. Please try again.');
                        window.turnstile.reset();
                    }, 1000);
                }
            } catch (error) {
                console.error('Error verifying token:', error);
                // Redirect anyway on error
                setTimeout(() => { 
                    window.location.href = "{{ route('login') }}?verified=1&token=" + token; 
                }, 1500);
            }
        }
        
        // Reset verification UI
        function resetVerification() {
            const securityMessage = document.getElementById('securityMessage');
            const statusDot = document.getElementById('statusDot');
            const statusText = document.getElementById('statusText');
            
            securityMessage.classList.remove('verified');
            securityMessage.innerHTML = '<span>Verification failed. Please try again.</span>';
            
            statusDot.classList.remove('verified');
            statusText.textContent = 'Verification failed';
        }
        
        // Initialize Turnstile
        function initializeTurnstile() {
            if (window.turnstile && typeof window.turnstile.render === 'function') {
                window.turnstile.render('#cf-turnstile-single', {
                    sitekey: SITE_KEY,
                    theme: 'dark',
                    language: 'en',
                    callback: onTurnstileOk,
                    'refresh-expired': 'auto',
                    'appearance': 'always'
                });
            } else {
                setTimeout(initializeTurnstile, 300);
            }
        }
        
        // Handle window resize for responsive adjustments
        function handleResize() {
            const isDesktop = window.innerWidth >= 768;
            const featuresGrid = document.querySelector('.features-grid');
            
            if (isDesktop && featuresGrid.style.display === 'none') {
                featuresGrid.style.display = 'grid';
            } else if (!isDesktop && featuresGrid.style.display !== 'none') {
                featuresGrid.style.display = 'none';
            }
        }
        
        // Initialize on DOM Load
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Turnstile
            initializeTurnstile();
            
            // Setup event listeners
            window.addEventListener('resize', handleResize);
            
            // Initial check
            handleResize();
            
            // Prevent scrolling on mobile
            document.body.style.overflow = 'hidden';
            document.documentElement.style.overflow = 'hidden';
        });
        
        // Prevent accidental zoom on mobile
        document.addEventListener('touchmove', function(e) {
            if (e.touches.length > 1) e.preventDefault();
        }, { passive: false });
        
        let lastTouchEnd = 0;
        document.addEventListener('touchend', function(e) {
            const now = Date.now();
            if (now - lastTouchEnd <= 300) {
                e.preventDefault();
            }
            lastTouchEnd = now;
        }, false);
    </script>
    
    <!-- Cloudflare Turnstile Script -->
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit&hl=en" async defer></script>
</body>
</html>
