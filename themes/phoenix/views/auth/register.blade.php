<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>X-Host | Create Account</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-light: #6366f1;
            --primary-dark: #4338ca;
            --secondary: #10b981;
            --secondary-dark: #059669;
            --error: #ef4444;
            --warning: #f59e0b;
            --glass-bg: rgba(255, 255, 255, 0.03);
            --glass-border: rgba(255, 255, 255, 0.1);
            --text-light: #f8fafc;
            --text-muted: #cbd5e1;
            --background-gradient: linear-gradient(135deg, 
                rgba(15, 23, 42, 0.95) 0%, 
                rgba(30, 41, 59, 0.92) 50%, 
                rgba(15, 23, 42, 0.95) 100%);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            width: 100%;
            /* إصلاح الخلفية - منع التمرير */
            overflow: hidden;
        }

        body {
            font-family: 'Inter', sans-serif;
            /* إصلاح الخلفية لتكون ثابتة وتغطي كامل الصفحة */
            background: 
                radial-gradient(circle at 20% 30%, rgba(79, 70, 229, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(16, 185, 129, 0.08) 0%, transparent 50%),
                url('https://f.top4top.io/p_364615hr30.jpg') no-repeat center center fixed;
            background-size: cover;
            color: var(--text-light);
            position: fixed; /* تغيير من relative إلى fixed */
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            min-height: 100vh;
            /* منع التمرير */
            overflow: hidden;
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
            opacity: 0.7;
        }

        .content-wrapper {
            position: fixed; /* تغيير من relative إلى fixed */
            z-index: 10;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
            overflow: auto; /* السماح بالتمرير داخل المحتوى فقط */
        }

        /* تصميم رئيسي للشاشات الكبيرة */
        .register-grid {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 30px;
            width: 100%;
            max-width: 500px;
            padding: 20px;
            margin: 0 auto;
        }

        /* Brand Section */
        .brand-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            width: 100%;
            flex-shrink: 0;
        }

        .logo-container {
            position: relative;
            margin-bottom: 15px;
            display: flex;
            justify-content: center;
        }

        .logo-main {
            width: 150px;
            height: 150px;
            filter: 
                drop-shadow(0 20px 40px rgba(0, 0, 0, 0.4))
                drop-shadow(0 0 80px rgba(79, 70, 229, 0.2));
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .logo-main:hover {
            transform: scale(1.05) rotate(-2deg);
            filter: 
                drop-shadow(0 25px 50px rgba(0, 0, 0, 0.5))
                drop-shadow(0 0 100px rgba(79, 70, 229, 0.3));
        }

        .logo-glow {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 180px;
            height: 180px;
            background: radial-gradient(circle, rgba(79, 70, 229, 0.15) 0%, transparent 70%);
            border-radius: 50%;
            z-index: -1;
            animation: pulse 4s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 0.5; }
            50% { opacity: 0.8; }
        }

        .brand-tagline {
            font-size: 1.1rem;
            font-weight: 300;
            color: var(--text-muted);
            letter-spacing: 0.5px;
            position: relative;
            padding: 12px 20px;
            background: rgba(255, 255, 255, 0.02);
            border-radius: 20px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            line-height: 1.5;
            text-align: center;
        }

        /* Register Panel */
        .register-panel {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            flex-shrink: 0;
        }

        .glass-card {
            width: 100%;
            background: rgba(255, 255, 255, 0.02);
            backdrop-filter: blur(40px) saturate(200%);
            -webkit-backdrop-filter: blur(40px) saturate(200%);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 24px;
            padding: 30px;
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 
                0 25px 60px rgba(0, 0, 0, 0.3),
                inset 0 1px 0 rgba(255, 255, 255, 0.1),
                0 0 0 1px rgba(255, 255, 255, 0.03);
        }

        .glass-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, 
                transparent, 
                rgba(255, 255, 255, 0.2), 
                transparent);
        }

        .glass-card:hover {
            border-color: rgba(255, 255, 255, 0.12);
            transform: translateY(-5px);
            box-shadow: 
                0 35px 80px rgba(0, 0, 0, 0.4),
                inset 0 1px 0 rgba(255, 255, 255, 0.15),
                0 0 0 1px rgba(255, 255, 255, 0.05);
        }

        .loading-bar {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, 
                transparent, 
                var(--primary), 
                var(--secondary), 
                transparent);
            background-size: 200% 100%;
            animation: loadingShimmer 2s linear infinite;
        }

        @keyframes loadingShimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        /* Form Elements */
        .form-header {
            text-align: center;
            margin-bottom: 25px;
        }

        .form-header h2 {
            font-size: 1.6rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--text-light) 0%, var(--text-muted) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .form-header p {
            color: var(--text-muted);
            font-size: 0.9rem;
            font-weight: 400;
        }

        .input-group {
            position: relative;
            margin-bottom: 16px;
        }

        .input-field {
            width: 100%;
            padding: 16px 16px 16px 48px;
            background: rgba(255, 255, 255, 0.03);
            border: 1.5px solid rgba(255, 255, 255, 0.08);
            border-radius: 14px;
            font-size: 14px;
            color: var(--text-light);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-weight: 400;
        }

        .input-field:focus {
            outline: none;
            border-color: var(--primary-light);
            background: rgba(255, 255, 255, 0.05);
            box-shadow: 
                0 0 0 4px rgba(99, 102, 241, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.05);
        }

        .input-field.error {
            border-color: var(--error);
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
        }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 16px;
            transition: color 0.3s ease;
        }

        .input-field:focus + .input-icon {
            color: var(--primary-light);
        }

        .input-field.error + .input-icon {
            color: var(--error);
        }

        .toggle-password {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            padding: 6px;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .toggle-password:hover {
            color: var(--text-light);
            background: rgba(255, 255, 255, 0.05);
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 16px 0 20px;
        }

        .checkbox-container {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .custom-checkbox {
            width: 18px;
            height: 18px;
            border-radius: 5px;
            border: 2px solid rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.03);
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .custom-checkbox:hover {
            border-color: rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.05);
        }

        .custom-checkbox.checked {
            background: var(--primary);
            border-color: var(--primary);
        }

        .custom-checkbox.checked::after {
            content: '✓';
            color: white;
            font-size: 12px;
            font-weight: bold;
        }

        .checkbox-label {
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            user-select: none;
        }

        /* Password Strength Indicator */
        .password-strength-container {
            margin: 8px 0 16px;
        }

        .password-strength-text {
            font-size: 11px;
            color: var(--text-muted);
            margin-bottom: 4px;
            display: flex;
            justify-content: space-between;
        }

        .password-strength-bar {
            height: 4px;
            border-radius: 2px;
            background: rgba(255, 255, 255, 0.05);
            overflow: hidden;
        }

        .password-strength-fill {
            height: 100%;
            width: 0%;
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        .password-strength-fill.weak {
            width: 25%;
            background: var(--error);
        }

        .password-strength-fill.medium {
            width: 50%;
            background: var(--warning);
        }

        .password-strength-fill.strong {
            width: 75%;
            background: var(--secondary);
        }

        .password-strength-fill.very-strong {
            width: 100%;
            background: var(--secondary-dark);
        }

        /* تحسينات Cloudflare Turnstile - تحسينات جديدة */
        .turnstile-container {
            margin: 20px 0;
            position: relative;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .turnstile-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            padding: 20px;
            background: rgba(255, 255, 255, 0.02);
            border-radius: 18px;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 
                0 20px 50px rgba(0, 0, 0, 0.25),
                0 10px 30px rgba(0, 0, 0, 0.15),
                inset 0 1px 0 rgba(255, 255, 255, 0.05),
                0 0 0 1px rgba(255, 255, 255, 0.03);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
            width: 100%;
            min-height: 120px;
            /* إصلاح لجعله يتناسب مع المحتوى */
            max-width: 100%;
        }

        .turnstile-wrapper::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, 
                transparent, 
                rgba(255, 255, 255, 0.05), 
                transparent);
            transition: left 0.7s ease;
        }

        .turnstile-wrapper:hover::before {
            left: 100%;
        }

        .turnstile-wrapper:hover {
            border-color: rgba(255, 255, 255, 0.12);
            box-shadow: 
                0 30px 70px rgba(0, 0, 0, 0.35),
                0 15px 40px rgba(0, 0, 0, 0.2),
                inset 0 1px 0 rgba(255, 255, 255, 0.08),
                0 0 0 1px rgba(255, 255, 255, 0.05);
            transform: translateY(-3px);
        }

        .turnstile-header {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 15px;
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 500;
            text-align: center;
            width: 100%;
            justify-content: center;
        }

        .turnstile-icon {
            color: #f6851b;
            font-size: 16px;
        }

        .turnstile-content {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 80px;
        }

        /* إصلاح مهم لعرض Cloudflare Turnstile بشكل صحيح */
        .cf-turnstile {
            width: 100% !important;
            max-width: 300px !important;
            display: flex !important;
            justify-content: center !important;
            align-items: center !important;
            margin: 0 auto !important;
        }

        .cf-turnstile iframe {
            width: 100% !important;
            min-width: 300px !important;
            height: 80px !important;
            border-radius: 12px !important;
            overflow: hidden !important;
            box-shadow: 
                0 10px 30px rgba(0, 0, 0, 0.2),
                0 5px 15px rgba(0, 0, 0, 0.1) !important;
            transition: box-shadow 0.3s ease;
            filter: brightness(0.9) contrast(1.1);
        }

        .cf-turnstile iframe:hover {
            box-shadow: 
                0 15px 40px rgba(0, 0, 0, 0.25),
                0 8px 20px rgba(0, 0, 0, 0.15) !important;
        }

        /* Submit Button */
        .submit-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border: none;
            border-radius: 14px;
            color: white;
            font-size: 15px;
            font-weight: 600;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 10px;
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, 
                transparent, 
                rgba(255, 255, 255, 0.1), 
                transparent);
            transition: left 0.6s ease;
        }

        .submit-btn:hover::before {
            left: 100%;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 
                0 15px 40px rgba(79, 70, 229, 0.3),
                0 5px 20px rgba(79, 70, 229, 0.2);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .submit-btn.loading {
            opacity: 0.8;
            cursor: not-allowed;
        }

        .loading-spinner {
            width: 18px;
            height: 18px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Message Container */
        .message-container {
            margin-bottom: 16px;
            width: 100%;
        }

        .error-message {
            padding: 14px 16px;
            background: linear-gradient(135deg, 
                rgba(239, 68, 68, 0.15) 0%, 
                rgba(239, 68, 68, 0.1) 100%);
            border: 1px solid rgba(239, 68, 68, 0.25);
            border-radius: 14px;
            color: #fecaca;
            font-size: 12px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideIn 0.3s ease-out;
            backdrop-filter: blur(10px);
        }

        .success-message {
            padding: 14px 16px;
            background: linear-gradient(135deg, 
                rgba(34, 197, 94, 0.15) 0%, 
                rgba(34, 197, 94, 0.1) 100%);
            border: 1px solid rgba(34, 197, 94, 0.25);
            border-radius: 14px;
            color: #bbf7d0;
            font-size: 12px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideIn 0.3s ease-out;
            backdrop-filter: blur(10px);
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Login Link */
        .login-link {
            text-align: center;
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            color: var(--text-muted);
            font-size: 13px;
            width: 100%;
        }

        .login-link a {
            color: var(--primary-light);
            text-decoration: none;
            font-weight: 600;
            margin-left: 6px;
            transition: all 0.2s ease;
            padding: 3px 6px;
            border-radius: 6px;
        }

        .login-link a:hover {
            color: var(--primary);
            background: rgba(79, 70, 229, 0.1);
        }

        /* Disabled state */
        .disabled-form {
            opacity: 0.6;
            pointer-events: none;
        }

        /* ========================================= */
        /* استعلامات الوسائط للتحكم في التمرير والمحاذاة */
        /* ========================================= */

        /* الشاشات الكبيرة - عرض 768px فأكثر */
        @media (min-width: 768px) {
            /* منع التمرير نهائياً */
            html, body {
                overflow: hidden;
                height: 100vh;
            }
            
            /* محاذاة المحتوى في منتصف الشاشة */
            .content-wrapper {
                justify-content: center;
                align-items: center;
                padding: 40px 20px;
                overflow: auto;
            }
            
            .register-grid {
                max-width: 450px;
                gap: 40px;
                padding: 30px;
            }
            
            .logo-main {
                width: 180px;
                height: 180px;
            }
            
            .logo-glow {
                width: 210px;
                height: 210px;
            }
            
            .brand-tagline {
                font-size: 1.2rem;
                padding: 15px 25px;
            }
            
            .glass-card {
                padding: 35px;
                border-radius: 28px;
            }
            
            .form-header h2 {
                font-size: 1.8rem;
            }
            
            .turnstile-wrapper {
                padding: 25px;
                min-height: 130px;
            }
            
            .cf-turnstile {
                max-width: 320px !important;
            }
            
            .cf-turnstile iframe {
                min-width: 320px !important;
                height: 85px !important;
            }
        }

        /* الشاشات المتوسطة والصغيرة - أقل من 768px */
        @media (max-width: 767px) {
            /* السماح بالتمرير داخل المحتوى فقط */
            html, body {
                overflow: hidden;
                height: 100vh;
            }
            
            .content-wrapper {
                justify-content: center;
                align-items: center;
                padding: 20px 15px;
                overflow: auto;
            }
            
            .register-grid {
                gap: 25px;
                padding: 15px;
            }
            
            .logo-main {
                width: 140px;
                height: 140px;
            }
            
            .logo-glow {
                width: 160px;
                height: 160px;
            }
            
            .brand-tagline {
                font-size: 1rem;
                padding: 10px 16px;
            }
            
            .glass-card {
                padding: 25px 20px;
            }
            
            .form-header h2 {
                font-size: 1.4rem;
            }
            
            .form-header p {
                font-size: 0.85rem;
            }
            
            .input-field {
                padding: 14px 14px 14px 44px;
                font-size: 13px;
            }
            
            .input-icon {
                left: 14px;
                font-size: 14px;
            }
            
            .turnstile-wrapper {
                padding: 16px;
                min-height: 110px;
            }
            
            .cf-turnstile {
                max-width: 280px !important;
            }
            
            .cf-turnstile iframe {
                min-width: 260px !important;
                height: 70px !important;
            }
        }

        /* تحسينات للشاشات الصغيرة جداً */
        @media (max-width: 480px) {
            body {
                padding: 0;
            }
            
            .content-wrapper {
                padding: 15px 10px;
                justify-content: center;
            }
            
            .register-grid {
                gap: 20px;
                padding: 10px;
            }
            
            .logo-main {
                width: 120px;
                height: 120px;
            }
            
            .logo-glow {
                width: 140px;
                height: 140px;
            }
            
            .brand-tagline {
                font-size: 0.9rem;
                padding: 8px 14px;
            }
            
            .glass-card {
                padding: 20px 16px;
            }
            
            .form-header {
                margin-bottom: 15px;
            }
            
            .form-header h2 {
                font-size: 1.3rem;
            }
            
            .turnstile-wrapper {
                padding: 14px;
                min-height: 100px;
            }
            
            .cf-turnstile {
                max-width: 240px !important;
            }
            
            .cf-turnstile iframe {
                min-width: 220px !important;
                height: 65px !important;
            }
        }

        /* تحسينات لشاشات الهواتف في الوضع الأفقي */
        @media (max-height: 600px) and (max-width: 767px) {
            .content-wrapper {
                padding: 10px;
                justify-content: center;
            }
            
            .register-grid {
                gap: 15px;
            }
            
            .logo-main {
                width: 100px;
                height: 100px;
            }
            
            .logo-glow {
                width: 120px;
                height: 120px;
            }
            
            .brand-tagline {
                font-size: 0.85rem;
                padding: 6px 12px;
            }
            
            .glass-card {
                padding: 18px 14px;
            }
            
            .form-header {
                margin-bottom: 12px;
            }
            
            .form-header h2 {
                font-size: 1.2rem;
            }
            
            .turnstile-wrapper {
                margin: 15px 0;
                padding: 12px;
                min-height: 90px;
            }
            
            .cf-turnstile {
                max-width: 220px !important;
            }
            
            .cf-turnstile iframe {
                min-width: 200px !important;
                height: 60px !important;
            }
        }

        /* الشاشات الكبيرة جداً */
        @media (min-width: 1200px) and (min-height: 800px) {
            .register-grid {
                max-width: 500px;
                gap: 50px;
            }
            
            .logo-main {
                width: 200px;
                height: 200px;
            }
            
            .logo-glow {
                width: 230px;
                height: 230px;
            }
            
            .brand-tagline {
                font-size: 1.3rem;
                padding: 18px 30px;
            }
            
            .glass-card {
                padding: 40px;
            }
            
            .form-header h2 {
                font-size: 2rem;
            }
            
            .turnstile-wrapper {
                min-height: 140px;
            }
            
            .cf-turnstile {
                max-width: 350px !important;
            }
            
            .cf-turnstile iframe {
                min-width: 340px !important;
                height: 90px !important;
            }
        }
    </style>
</head>
<body>
    <!-- Particles Background -->
    <div id="particles-js" class="particles-js"></div>
    
    <div class="content-wrapper">
        <div class="register-grid">
            <!-- Brand Section -->
            <div class="brand-section">
                <div class="logo-container">
                    <div class="logo-glow"></div>
                    <img src="https://a.top4top.io/p_3605ck8qd0.png" alt="X-Host Logo" class="logo-main">
                </div>
                <div class="brand-tagline">
                    Premium Cloud Hosting Solutions for Modern Businesses
                </div>
            </div>
            
            <!-- Register Panel -->
            <div class="register-panel">
                <div class="glass-card @if(!app(App\Settings\UserSettings::class)->creation_enabled) disabled-form @endif">
                    <div class="loading-bar"></div>
                    
                    <!-- Form Header -->
                    <div class="form-header">
                        <h2>Create Account</h2>
                        <p>Join our community and start your journey</p>
                    </div>
                    
                    <!-- Message Container -->
                    <div id="messageContainer" class="message-container">
                        @if($errors->any())
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                <span>{{ $errors->first() }}</span>
                            </div>
                        @endif
                        
                        @if($errors->has('ptero_registration_error'))
                            @foreach($errors->get('ptero_registration_error') as $error)
                                <div class="error-message">
                                    <i class="fas fa-exclamation-circle"></i>
                                    <span>{{ $error }}</span>
                                </div>
                            @endforeach
                        @endif
                        
                        @if(!app(App\Settings\UserSettings::class)->creation_enabled)
                            <div class="error-message">
                                <i class="fas fa-info-circle"></i>
                                <span>The system administrator has blocked the registration of new users!</span>
                            </div>
                        @endif
                    </div>
                    
                    @if(app(App\Settings\UserSettings::class)->creation_enabled)
                    <!-- Register Form -->
                    <form id="registerForm" method="POST" action="{{ route('register') }}" novalidate>
                        @csrf
                        
                        <!-- Username Field -->
                        <div class="input-group">
                            <input type="text" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name') }}" 
                                   required 
                                   autofocus 
                                   autocomplete="username"
                                   class="input-field"
                                   placeholder="Username">
                            <div class="input-icon">
                                <i class="fas fa-user"></i>
                            </div>
                        </div>
                        
                        <!-- Email Field -->
                        <div class="input-group">
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   required 
                                   autocomplete="email"
                                   class="input-field"
                                   placeholder="Email address">
                            <div class="input-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                        </div>
                        
                        <!-- Password Field -->
                        <div class="input-group">
                            <input type="password" 
                                   id="password" 
                                   name="password" 
                                   required 
                                   autocomplete="new-password"
                                   class="input-field"
                                   placeholder="Password">
                            <div class="input-icon">
                                <i class="fas fa-lock"></i>
                            </div>
                            <button type="button" class="toggle-password" id="togglePassword">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                        
                        <!-- Password Strength Indicator -->
                        <div class="password-strength-container" id="passwordStrengthContainer">
                            <div class="password-strength-text">
                                <span id="strengthText">Password strength</span>
                                <span id="strengthValue"></span>
                            </div>
                            <div class="password-strength-bar">
                                <div class="password-strength-fill" id="passwordStrengthFill"></div>
                            </div>
                        </div>
                        
                        <!-- Confirm Password Field -->
                        <div class="input-group">
                            <input type="password" 
                                   id="password_confirmation" 
                                   name="password_confirmation" 
                                   required 
                                   autocomplete="new-password"
                                   class="input-field"
                                   placeholder="Confirm password">
                            <div class="input-icon">
                                <i class="fas fa-lock"></i>
                            </div>
                            <button type="button" class="toggle-password" id="togglePasswordConfirmation">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                        
                        <!-- Referral Code Field -->
                        @if(app(App\Settings\ReferralSettings::class)->enabled)
                        <div class="input-group">
                            <input type="text" 
                                   id="referral_code" 
                                   name="referral_code" 
                                   value="{{ Request::get('ref') }}" 
                                   autocomplete="off"
                                   class="input-field"
                                   placeholder="Referral code (optional)">
                            <div class="input-icon">
                                <i class="fas fa-user-friends"></i>
                            </div>
                        </div>
                        @endif
                        
                        <!-- Terms Checkbox -->
                        @php($website_settings = app(App\Settings\WebsiteSettings::class))
                        @if($website_settings->show_tos)
                        <div class="form-options">
                            <div class="checkbox-container">
                                <div class="custom-checkbox" id="termsCheckbox"></div>
                                <label for="terms" class="checkbox-label">
                                    I agree to the 
                                    <a target="_blank" href="{{ route('terms', 'tos') }}" class="text-blue-400 hover:text-blue-300" style="margin-left: 2px;">Terms of Service</a>
                                </label>
                                <input type="checkbox" 
                                       id="terms" 
                                       name="terms" 
                                       value="agree"
                                       required
                                       style="display: none;">
                            </div>
                        </div>
                        @endif
                        
                        <!-- Professional Cloudflare Turnstile -->
                        @php($recaptchaVersion = app(App\Settings\GeneralSettings::class)->recaptcha_version)
                        @if($recaptchaVersion)
                            <div class="turnstile-container">
                                <div class="turnstile-wrapper">
                                    <div class="turnstile-header">
                                        <i class="fas fa-shield-alt turnstile-icon"></i>
                                        <span>Security Verification</span>
                                    </div>
                                    <div class="turnstile-content">
                                        @switch($recaptchaVersion)
                                            @case('v2')
                                                <div class="recaptcha-wrapper">
                                                    {!! htmlFormSnippet() !!}
                                                </div>
                                            @break

                                            @case('v3')
                                                <div class="recaptcha-wrapper">
                                                    {!! RecaptchaV3::field('recaptchathree') !!}
                                                </div>
                                            @break

                                            @case('turnstile')
                                                <div style="width: 100%; display: flex; justify-content: center;">
                                                    <x-turnstile-widget 
                                                        theme="dark" 
                                                        language="en-us" 
                                                        size="normal"
                                                        class="cf-turnstile"
                                                    />
                                                </div>
                                                @error('turnstile')
                                                    <p class="error-message">{{ $message }}</p>
                                                @enderror
                                            @break
                                        @endswitch
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        <!-- Submit Button -->
                        <button type="submit" class="submit-btn" id="submitBtn">
                            <i class="fas fa-user-plus"></i>
                            <span id="submitText">Create Account</span>
                            <div id="loadingSpinner" class="loading-spinner" style="display: none;"></div>
                        </button>
                    </form>
                    @endif
                    
                    <!-- Login Link -->
                    <div class="login-link">
                        Already have an account?
                        <a href="{{ route('login') }}">Sign in</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize particles
            particlesJS('particles-js', {
                particles: {
                    number: { value: 30, density: { enable: true, value_area: 800 } },
                    color: { value: "#94a3b8" },
                    shape: { type: "circle" },
                    opacity: { value: 0.2, random: true, anim: { enable: true, speed: 0.5 } },
                    size: { value: 2, random: true, anim: { enable: true, speed: 1 } },
                    line_linked: { 
                        enable: true, 
                        distance: 150, 
                        color: "#94a3b8", 
                        opacity: 0.05, 
                        width: 1 
                    },
                    move: { 
                        enable: true, 
                        speed: 0.6, 
                        direction: "none", 
                        random: true, 
                        out_mode: "out" 
                    }
                },
                interactivity: {
                    detect_on: "canvas",
                    events: { onhover: { enable: false }, onclick: { enable: false } },
                    modes: { repulse: { distance: 100, duration: 0.4 } }
                },
                retina_detect: true
            });

            // Password toggle
            const togglePassword = document.getElementById('togglePassword');
            const togglePasswordConfirmation = document.getElementById('togglePasswordConfirmation');
            const passwordInput = document.getElementById('password');
            const passwordConfirmationInput = document.getElementById('password_confirmation');
            
            function setupPasswordToggle(button, input) {
                if (button && input) {
                    button.addEventListener('click', function() {
                        const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                        input.setAttribute('type', type);
                        this.innerHTML = type === 'password' ? '<i class="far fa-eye"></i>' : '<i class="far fa-eye-slash"></i>';
                    });
                }
            }
            
            setupPasswordToggle(togglePassword, passwordInput);
            setupPasswordToggle(togglePasswordConfirmation, passwordConfirmationInput);

            // Terms checkbox
            const termsCheckbox = document.getElementById('termsCheckbox');
            const termsInput = document.getElementById('terms');
            
            if (termsCheckbox && termsInput) {
                termsCheckbox.addEventListener('click', function() {
                    this.classList.toggle('checked');
                    termsInput.checked = this.classList.contains('checked');
                });
            }

            // Password strength indicator
            const passwordStrengthFill = document.getElementById('passwordStrengthFill');
            const strengthText = document.getElementById('strengthText');
            const strengthValue = document.getElementById('strengthValue');
            
            if (passwordInput && passwordStrengthFill) {
                passwordInput.addEventListener('input', function() {
                    const password = this.value;
                    let strength = 0;
                    
                    // Length check
                    if (password.length >= 8) strength++;
                    // Lowercase & uppercase check
                    if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
                    // Numbers check
                    if (password.match(/\d/)) strength++;
                    // Special characters check
                    if (password.match(/[^a-zA-Z\d]/)) strength++;
                    
                    // Update strength indicator
                    passwordStrengthFill.className = 'password-strength-fill';
                    strengthValue.textContent = '';
                    
                    if (password.length === 0) {
                        passwordStrengthFill.style.width = '0';
                        strengthText.textContent = 'Password strength';
                    } else if (strength < 2) {
                        passwordStrengthFill.classList.add('weak');
                        strengthText.textContent = 'Weak';
                        strengthValue.textContent = '25%';
                    } else if (strength < 3) {
                        passwordStrengthFill.classList.add('medium');
                        strengthText.textContent = 'Medium';
                        strengthValue.textContent = '50%';
                    } else if (strength < 4) {
                        passwordStrengthFill.classList.add('strong');
                        strengthText.textContent = 'Strong';
                        strengthValue.textContent = '75%';
                    } else {
                        passwordStrengthFill.classList.add('very-strong');
                        strengthText.textContent = 'Very strong';
                        strengthValue.textContent = '100%';
                    }
                });
            }

            // Form handling
            const registerForm = document.getElementById('registerForm');
            const messageContainer = document.getElementById('messageContainer');
            const submitBtn = document.getElementById('submitBtn');
            const submitText = document.getElementById('submitText');
            const loadingSpinner = document.getElementById('loadingSpinner');

            function showMessage(message, type = 'error') {
                if (!messageContainer) return;
                
                messageContainer.innerHTML = '';
                const messageDiv = document.createElement('div');
                messageDiv.className = type === 'error' ? 'error-message' : 'success-message';
                messageDiv.innerHTML = `
                    <i class="fas fa-${type === 'error' ? 'exclamation-circle' : 'check-circle'}"></i>
                    <span>${message}</span>
                `;
                messageContainer.appendChild(messageDiv);
                
                if (type === 'success') {
                    setTimeout(() => messageDiv.remove(), 5000);
                }
            }

            function setLoading(isLoading) {
                if (!submitBtn || !submitText || !loadingSpinner) return;
                
                if (isLoading) {
                    submitBtn.classList.add('loading');
                    submitText.style.display = 'none';
                    loadingSpinner.style.display = 'block';
                    submitBtn.disabled = true;
                } else {
                    submitBtn.classList.remove('loading');
                    submitText.style.display = 'block';
                    loadingSpinner.style.display = 'none';
                    submitBtn.disabled = false;
                }
            }

            if (registerForm) {
                registerForm.addEventListener('submit', async function(e) {
                    e.preventDefault();
                    
                    // Clear previous messages and errors
                    if (messageContainer) messageContainer.innerHTML = '';
                    document.querySelectorAll('.input-field').forEach(input => {
                        input.classList.remove('error');
                    });

                    // Basic validation
                    const username = document.getElementById('name')?.value.trim() || '';
                    const email = document.getElementById('email')?.value.trim() || '';
                    const password = document.getElementById('password')?.value || '';
                    const confirmPassword = document.getElementById('password_confirmation')?.value || '';
                    const termsCheckbox = document.getElementById('termsCheckbox');

                    let errors = [];

                    if (!username) {
                        errors.push('Username is required');
                        document.getElementById('name')?.classList.add('error');
                    }
                    
                    if (!email) {
                        errors.push('Email is required');
                        document.getElementById('email')?.classList.add('error');
                    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                        errors.push('Please enter a valid email address');
                        document.getElementById('email')?.classList.add('error');
                    }
                    
                    if (!password) {
                        errors.push('Password is required');
                        document.getElementById('password')?.classList.add('error');
                    } else if (password.length < 8) {
                        errors.push('Password must be at least 8 characters long');
                        document.getElementById('password')?.classList.add('error');
                    }
                    
                    if (!confirmPassword) {
                        errors.push('Please confirm your password');
                        document.getElementById('password_confirmation')?.classList.add('error');
                    } else if (password !== confirmPassword) {
                        errors.push('Passwords do not match');
                        document.getElementById('password_confirmation')?.classList.add('error');
                    }
                    
                    if (termsCheckbox && !termsCheckbox.classList.contains('checked')) {
                        errors.push('You must agree to the Terms of Service');
                    }

                    if (errors.length > 0) {
                        showMessage(errors[0], 'error');
                        return;
                    }

                    setLoading(true);

                    try {
                        const formData = new FormData(registerForm);
                        const response = await fetch(registerForm.action, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            }
                        });

                        const contentType = response.headers.get('content-type');
                        
                        if (contentType && contentType.includes('application/json')) {
                            const data = await response.json();
                            
                            if (response.ok) {
                                // Successful registration
                                showMessage('Registration successful! Redirecting...', 'success');
                                setTimeout(() => {
                                    window.location.href = data.redirect || '/';
                                }, 1500);
                            } else {
                                // Handle errors
                                if (data.errors) {
                                    Object.keys(data.errors).forEach(field => {
                                        const input = document.getElementById(field);
                                        if (input) {
                                            showMessage(data.errors[field][0], 'error');
                                            input.classList.add('error');
                                        }
                                    });
                                } else if (data.message) {
                                    showMessage(data.message, 'error');
                                }
                            }
                        } else {
                            // Redirect or HTML response
                            window.location.href = response.url;
                        }
                    } catch (error) {
                        console.error('Registration error:', error);
                        showMessage('An error occurred. Please try again.', 'error');
                    } finally {
                        setLoading(false);
                    }
                });

                // Clear errors on input
                document.querySelectorAll('.input-field').forEach(input => {
                    input.addEventListener('input', function() {
                        this.classList.remove('error');
                        if (messageContainer) messageContainer.innerHTML = '';
                    });
                });

                // Add focus effects to inputs
                document.querySelectorAll('.input-field').forEach(input => {
                    input.addEventListener('focus', function() {
                        this.parentElement.style.transform = 'translateY(-2px)';
                    });
                    
                    input.addEventListener('blur', function() {
                        this.parentElement.style.transform = 'translateY(0)';
                    });
                });
            }

            // ضبط خلفية الصورة لمنع التمرير
            function fixBackgroundImage() {
                const body = document.body;
                const contentWrapper = document.querySelector('.content-wrapper');
                
                // جعل الخلفية ثابتة
                body.style.backgroundAttachment = 'fixed';
                body.style.backgroundPosition = 'center center';
                body.style.backgroundRepeat = 'no-repeat';
                body.style.backgroundSize = 'cover';
                
                // التأكد من أن المحتوى في المنتصف
                if (contentWrapper) {
                    contentWrapper.style.display = 'flex';
                    contentWrapper.style.alignItems = 'center';
                    contentWrapper.style.justifyContent = 'center';
                }
            }
            
            // تهيئة الخلفية
            fixBackgroundImage();
            
            // تحديث عند تغيير حجم النافذة
            window.addEventListener('resize', fixBackgroundImage);
            
            // منع التمرير الكامل للصفحة
            document.addEventListener('wheel', function(e) {
                e.preventDefault();
            }, { passive: false });
            
            document.addEventListener('touchmove', function(e) {
                e.preventDefault();
            }, { passive: false });
            
            // منع التمرير باستخدام مفاتيح لوحة المفاتيح
            document.addEventListener('keydown', function(e) {
                if (e.key === 'ArrowDown' || e.key === 'ArrowUp' || 
                    e.key === ' ' || e.key === 'PageDown' || e.key === 'PageUp') {
                    e.preventDefault();
                }
            });
            
            // ضبط Cloudflare Turnstile للظهور بشكل صحيح
            function adjustTurnstileSize() {
                const turnstileWidget = document.querySelector('.cf-turnstile iframe');
                if (turnstileWidget) {
                    turnstileWidget.style.width = '100%';
                    turnstileWidget.style.height = '80px';
                    turnstileWidget.style.maxWidth = '300px';
                    turnstileWidget.style.margin = '0 auto';
                }
            }
            
            // ضبط الحجم بعد تحميل الصفحة
            setTimeout(adjustTurnstileSize, 100);
            
            // إعادة ضبط الحجم عند تغيير حجم النافذة
            window.addEventListener('resize', adjustTurnstileSize);
        });
    </script>
</body>
</html>
