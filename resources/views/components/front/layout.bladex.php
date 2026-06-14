<!DOCTYPE html>

<!--
 // WEBSITE: https://themefisher.com
 // TWITTER: https://twitter.com/themefisher
 // FACEBOOK: https://www.facebook.com/themefisher
 // GITHUB: https://github.com/themefisher/
-->

<html lang="en">
<head>

  <!-- Basic Page Needs
  ================================================== -->
  <meta charset="utf-8">
  <title>
        @isset($pageTitle)
            {{ $pageTitle." | " }}
        @endisset
            {{ strtoupper(getenv('APP_NAME')) }}
  </title>
<!-- Open Graph Meta Tags -->
<meta property="og:title" content="Dua Prodi Sistem Informasi & Teknik Informatika Universitas Dumai Raih Akreditasi Baik Sekali">
<meta property="og:description" content="Prestasi membanggakan diraih oleh Fakultas Ilmu Komputer Universitas Dumai. Prodi Sistem Informasi dan Teknik Informatika berhasil memperoleh akreditasi Baik Sekali dari LAM INFOKOM.">
<meta property="og:image" content="https://hmsi-unidum.my.id/storage/01K39B5A7CBE8D5GGYDRX8VQXV.jpeg">
<meta property="og:url" content="https://hmsi-unidum.my.id/blog/post/dua-prodi-sistem-informasi-teknik-informatika-fakultas-ilmu-komputer-universitas-dumai-raih-akreditasi-baik-sekali-dari-lam-infokom">
<meta property="og:type" content="article">

  <!-- Mobile Specific Metas
  ================================================== -->
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="description" content="
        @isset($pageTitle)
            {{ $pageTitle." | " }}
        @endisset
            {{ strtoupper(getenv('APP_NAME')) }}
			">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <meta name="author" content="HMSI UNIDUM">
  <meta name="generator" content="HMSI UNIDUM">

  <!-- Favicon -->
  <link rel="shortcut icon" type="image/x-icon" href="{{ asset('storage/logo/hmsi-unidum.png') }}" />

  <!-- CSS
  ================================================== -->
  <!-- Themefisher Icon font -->
  <link rel="stylesheet" href="{{ asset('theme/plugins/themefisher-font/style.css') }}">
  <!-- bootstrap.min css -->
  <link rel="stylesheet" href="{{ asset('theme/plugins/bootstrap/bootstrap.min.css') }}">
  <!-- Lightbox.min css -->
  <link rel="stylesheet" href="{{ asset('theme/plugins/lightbox2/css/lightbox.min.css') }}">
  <!-- animation css -->
  <link rel="stylesheet" href="{{ asset('theme/plugins/animate/animate.css') }}">
  <!-- Slick Carousel -->
  <link rel="stylesheet" href="{{ asset('theme/plugins/slick/slick.css') }}">
  <!-- Main Stylesheet -->
  <link rel="stylesheet" href="{{ asset('theme/css/style.css') }}">
<style>
        /* Chat Balloon Styles */
        .chat-balloon {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1050;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        /* Style 1: Rounded Rectangle with Icon and Text */
        .chat-balloon-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 30px;
            box-shadow: 0 4px 20px rgba(102, 126, 234, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 16px;
            font-weight: 600;
            padding: 12px 20px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            gap: 8px;
            min-width: 120px;
        }

        .chat-balloon-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(102, 126, 234, 0.6);
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            color: white;
        }

        .chat-balloon-btn:active {
            transform: translateY(0);
        }

        /* Pulse animation */
        .chat-balloon-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            border-radius: 30px;
            background: rgba(255, 255, 255, 0.2);
            transform: scale(0);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(0);
                opacity: 1;
            }
            100% {
                transform: scale(1.2);
                opacity: 0;
            }
        }

        /* Icon styling */
        .chat-balloon-icon {
            font-size: 18px;
            z-index: 1;
        }

        /* Text styling */
        .chat-balloon-text {
            z-index: 1;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        /* Tooltip */
        .chat-balloon-tooltip {
            position: absolute;
            right: 0;
            bottom: 70px;
            background: #333;
            color: white;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 14px;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            pointer-events: none;
        }

        .chat-balloon-tooltip::after {
            content: '';
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            border: 6px solid transparent;
            border-top-color: #333;
        }

        .chat-balloon:hover .chat-balloon-tooltip {
            opacity: 1;
            visibility: visible;
        }

        /* Notification badge */
        .chat-notification {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #ff4757;
            color: white;
            border-radius: 50%;
            width: 22px;
            height: 22px;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            animation: bounce 1s infinite;
            border: 2px solid white;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-5px);
            }
            60% {
                transform: translateY(-3px);
            }
        }

        /* Mobile responsiveness */
        @media (max-width: 768px) {
            .chat-balloon {
                bottom: 15px;
                right: 15px;
            }
            
            .chat-balloon-btn {
                padding: 10px 16px;
                font-size: 14px;
                min-width: 100px;
            }
            
            .chat-balloon-icon {
                font-size: 16px;
            }
            
            .chat-balloon-tooltip {
                display: none;
            }
        }

        /* Alternative Style 2: Circular with text below */
        .chat-balloon-style-2 {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        .chat-balloon-style-2 .chat-balloon-btn {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            padding: 0;
            min-width: auto;
        }

        .chat-balloon-style-2 .chat-balloon-text {
            background: rgba(0, 0, 0, 0.8);
            color: white;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }

        /* Alternative Style 3: Speech bubble style */
        .chat-balloon-style-3 .chat-balloon-btn {
            border-radius: 20px;
            position: relative;
        }

        .chat-balloon-style-3 .chat-balloon-btn::after {
            content: '';
            position: absolute;
            bottom: -8px;
            right: 20px;
            width: 0;
            height: 0;
            border-left: 10px solid transparent;
            border-right: 10px solid transparent;
            border-top: 10px solid #667eea;
        }

        /* WhatsApp Style */
        .chat-balloon-whatsapp .chat-balloon-btn {
            background: #25d366;
            box-shadow: 0 4px 20px rgba(37, 211, 102, 0.4);
        }

        .chat-balloon-whatsapp .chat-balloon-btn:hover {
            background: #128c7e;
            box-shadow: 0 6px 25px rgba(37, 211, 102, 0.6);
        }
    </style>
</head>
<body id="body">

  <!--
  Start Preloader
  ==================================== -->
  <div id="preloader">
    <div class='preloader'>
      <span></span>
      <span></span>
      <span></span>
      <span></span>
      <span></span>
      <span></span>
    </div>
  </div>
  <!--
  End Preloader
  ==================================== -->
  
    <!-- Chat Balloon --><!-- Style 1: Default rounded rectangle with icon and text -->
    <div class="chat-balloon" id="chatBalloon">
        <div class="chat-balloon-tooltip">Get instant help from our AI assistant!</div>
        <button class="chat-balloon-btn" type="button">
            <i class="fas fa-robot chat-balloon-icon"></i>
            <span class="chat-balloon-text">AI Assistant</span>
            <!-- <span class="chat-notification">1</span> -->
        </button>
    </div>
{{ $slot }}
<!-- 
    Essential Scripts
    =====================================-->
<!-- Main jQuery -->
<script src="{{ asset('theme/plugins/jquery/jquery.min.js') }}"></script>

<!-- Bootstrap4 -->
<script src="{{ asset('theme/plugins/bootstrap/bootstrap.min.js') }}"></script>
<!-- Parallax -->
<script src="{{ asset('theme/plugins/parallax/jquery.parallax-1.1.3.js') }}"></script>
<!-- lightbox -->
<script src="{{ asset('theme/plugins/lightbox2/js/lightbox.min.js') }}"></script>
<!-- Owl Carousel -->
<script src="{{ asset('theme/plugins/slick/slick.min.js') }}"></script>
<!-- filter -->
<script src="{{ asset('theme/plugins/filterizr/jquery.filterizr.min.js') }}"></script>
<!-- Smooth Scroll js -->
<script src="{{ asset('theme/plugins/smooth-scroll/smooth-scroll.min.js') }}"></script>

<!-- Custom js -->
<script src="{{ asset('theme/js/script.js') }}"></script>

    <script>
        // Chat balloon functionality
        document.getElementById('chatBalloon').addEventListener('click', function() {
            // Option 1: Redirect to chat page
            //window.location.href = '/chat';
            
            // Option 2: Open in new tab/window
            window.open('/chat', '_blank');
            
            // Option 3: Open in popup window
            // window.open('/chat', 'chatWindow', 'width=800,height=600,scrollbars=yes,resizable=yes');
        });

        // Optional: Add some interactive effects
        const chatBalloon = document.getElementById('chatBalloon');
        
        // Add click animation
        chatBalloon.addEventListener('mousedown', function() {
            this.style.transform = 'scale(0.95)';
        });
        
        chatBalloon.addEventListener('mouseup', function() {
            this.style.transform = 'scale(1)';
        });
        
        // Optional: Show notification after some time
        setTimeout(function() {
            const notification = document.createElement('span');
            notification.className = 'chat-notification';
            notification.textContent = '1';
            chatBalloon.querySelector('.chat-balloon-btn').appendChild(notification);
            
            // Remove notification after click
            chatBalloon.addEventListener('click', function() {
                const notif = this.querySelector('.chat-notification');
                if (notif) {
                    notif.remove();
                }
            });
        }, 5000); // Show notification after 5 seconds
    </script>
	
</body>

</html>



