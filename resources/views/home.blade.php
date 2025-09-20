<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delícias & Serviços - Sabores Autênticos</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }

        /* Paleta de cores TMCEL */
        :root {
            --tmcel-blue: #0066CC;
            --tmcel-red: #E31E24;
            --tmcel-light-blue: #4A90E2;
            --tmcel-dark-blue: #003D7A;
        }

        /* Gradientes personalizados com paleta TMCEL */
        .gradient-bg {
            background: linear-gradient(135deg, var(--tmcel-blue) 0%, var(--tmcel-dark-blue) 100%);
        }

        .hero-gradient {
            background: linear-gradient(135deg, var(--tmcel-blue) 0%, var(--tmcel-red) 50%, var(--tmcel-light-blue) 100%);
        }

        .card-gradient {
            background: linear-gradient(145deg, #ffffff 0%, #f8fafc 100%);
        }

        /* Glassmorphism effect */
        .glass {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }

        /* Animações personalizadas */
        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        @keyframes glow {

            0%,
            100% {
                box-shadow: 0 0 20px rgba(227, 30, 36, 0.3);
            }

            50% {
                box-shadow: 0 0 40px rgba(227, 30, 36, 0.6);
            }
        }

        @keyframes slideInLeft {
            from {
                transform: translateX(-100px);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes slideInRight {
            from {
                transform: translateX(100px);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes fadeInUp {
            from {
                transform: translateY(50px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes scaleIn {
            from {
                transform: scale(0.8);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        .animate-glow {
            animation: glow 3s ease-in-out infinite;
        }

        .animate-slide-left {
            animation: slideInLeft 0.8s ease-out forwards;
        }

        .animate-slide-right {
            animation: slideInRight 0.8s ease-out forwards;
        }

        .animate-fade-up {
            animation: fadeInUp 0.8s ease-out forwards;
        }

        .animate-scale-in {
            animation: scaleIn 0.6s ease-out forwards;
        }

        /* Hover effects */
        .hover-lift {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .hover-lift:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 102, 204, 0.15);
        }

        /* Botões modernos com cores TMCEL */
        .btn-modern {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .btn-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-modern:hover::before {
            left: 100%;
        }

        /* Classes utilitárias para cores TMCEL */
        .text-tmcel-blue {
            color: var(--tmcel-blue);
        }

        .text-tmcel-red {
            color: var(--tmcel-red);
        }

        .text-tmcel-light-blue {
            color: var(--tmcel-light-blue);
        }

        .text-tmcel-dark-blue {
            color: var(--tmcel-dark-blue);
        }

        .bg-tmcel-blue {
            background-color: var(--tmcel-blue);
        }

        .bg-tmcel-red {
            background-color: var(--tmcel-red);
        }

        .bg-tmcel-light-blue {
            background-color: var(--tmcel-light-blue);
        }

        .bg-tmcel-dark-blue {
            background-color: var(--tmcel-dark-blue);
        }

        .gradient-tmcel-primary {
            background: linear-gradient(135deg, var(--tmcel-blue) 0%, var(--tmcel-light-blue) 100%);
        }

        .gradient-tmcel-accent {
            background: linear-gradient(135deg, var(--tmcel-red) 0%, #FF4A50 100%);
        }

        /* Efeito parallax */
        .parallax {
            transform: translateZ(0);
            transition: transform 0.3s ease-out;
        }

        /* Cards com efeito de inclinação */
        .dish-card {
            perspective: 1000px;
            transition: all 0.3s ease;
        }

        .dish-card:hover .dish-inner {
            transform: rotateY(5deg) rotateX(5deg);
        }

        .dish-inner {
            transform-style: preserve-3d;
            transition: transform 0.3s ease;
        }

        /* Navbar glassmorphism */
        .navbar-glass {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(0, 102, 204, 0.1);
        }

        /* Loading animation */
        .loading-dot {
            animation: loadingDot 1.4s infinite ease-in-out both;
        }

        .loading-dot:nth-child(1) {
            animation-delay: -0.32s;
        }

        .loading-dot:nth-child(2) {
            animation-delay: -0.16s;
        }

        @keyframes loadingDot {

            0%,
            80%,
            100% {
                transform: scale(0);
            }

            40% {
                transform: scale(1);
            }
        }

        /* Mobile optimizations */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
                line-height: 1.2;
            }

            .hero-subtitle {
                font-size: 1.1rem;
            }
        }

        /* Scroll indicator com cores TMCEL */
        .scroll-indicator {
            position: fixed;
            top: 0;
            left: 0;
            width: 0%;
            height: 4px;
            background: linear-gradient(90deg, var(--tmcel-blue), var(--tmcel-red));
            z-index: 9999;
            transition: width 0.1s ease-out;
        }

        /* Text gradients TMCEL */
        .text-gradient-tmcel {
            background: linear-gradient(135deg, var(--tmcel-blue) 0%, var(--tmcel-red) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
    </style>
</head>

<body class="bg-gray-50">
    <!-- Scroll Progress Indicator -->
    <div class="scroll-indicator" id="scrollIndicator"></div>

    <!-- Navbar -->
    <nav class="fixed w-full top-0 z-50 navbar-glass transition-all duration-300" id="navbar">
        <div class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 gradient-tmcel-primary rounded-full flex items-center justify-center animate-glow">
                        <i class="mdi mdi-food-variant text-white text-xl"></i>
                    </div>
                    <span class="text-2xl font-bold text-gradient-tmcel">
                        Delícias & Serviços
                    </span>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#home" class="text-gray-700 hover:text-tmcel-blue transition-colors duration-300 font-medium">Início</a>
                    <a href="#about" class="text-gray-700 hover:text-tmcel-blue transition-colors duration-300 font-medium">Sobre</a>
                    <a href="#menu" class="text-gray-700 hover:text-tmcel-blue transition-colors duration-300 font-medium">Menu</a>
                    <a href="#contact" class="text-gray-700 hover:text-tmcel-blue transition-colors duration-300 font-medium">Contacto</a>
                    <a href="/entrar"class="gradient-tmcel-primary text-white px-6 py-2 rounded-full hover:shadow-lg transition-all duration-300 btn-modern">
                        <i class="mdi mdi-login mr-2"></i>Área de Gestão
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <button class="md:hidden text-gray-700 hover:text-tmcel-blue transition-colors" id="mobileMenuBtn">
                    <i class="mdi mdi-menu text-2xl"></i>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div class="md:hidden mt-4 space-y-3 hidden" id="mobileMenu">
                <a href="#home" class="block text-gray-700 hover:text-tmcel-blue py-2 transition-colors">Início</a>
                <a href="#about" class="block text-gray-700 hover:text-tmcel-blue py-2 transition-colors">Sobre</a>
                <a href="#menu" class="block text-gray-700 hover:text-tmcel-blue py-2 transition-colors">Menu</a>
                <a href="#contact" class="block text-gray-700 hover:text-tmcel-blue py-2 transition-colors">Contacto</a>
                <button class="w-full gradient-tmcel-primary text-white py-2 rounded-full">
                    Área de Gestão
                </button>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="min-h-screen flex items-center justify-center relative overflow-hidden">
        <div class="absolute inset-0 hero-gradient"></div>
        <div class="absolute inset-0 bg-black opacity-20"></div>

        <!-- Floating elements -->
        <div class="absolute top-20 left-10 w-20 h-20 bg-white rounded-full opacity-10 animate-float"></div>
        <div class="absolute top-40 right-20 w-32 h-32 bg-white rounded-full opacity-10 animate-float" style="animation-delay: 2s;"></div>
        <div class="absolute bottom-20 left-1/4 w-16 h-16 bg-white rounded-full opacity-10 animate-float" style="animation-delay: 4s;"></div>

        <div class="relative z-10 text-center text-white px-6 max-w-4xl mx-auto">
            <h1 class="hero-title text-6xl md:text-7xl font-bold mb-6 animate-fade-up">
                Sabores <span class="text-yellow-300">Autênticos</span>
            </h1>
            <p class="hero-subtitle text-xl md:text-2xl mb-8 opacity-90 animate-fade-up" style="animation-delay: 0.2s;">
                Delícias frescas preparadas com amor e tradição
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center animate-fade-up" style="animation-delay: 0.4s;">
                <button class="bg-white text-tmcel-blue px-8 py-4 rounded-full font-semibold hover:shadow-2xl transition-all duration-300 hover-lift btn-modern">
                    <i class="mdi mdi-food-fork-drink mr-2"></i>Explorar Menu
                </button>
                <button class="glass text-white px-8 py-4 rounded-full font-semibold hover:shadow-2xl transition-all duration-300 hover-lift btn-modern">
                    <i class="mdi mdi-whatsapp mr-2"></i>Fazer Pedido
                </button>
            </div>
        </div>

        <!-- Scroll indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
            <i class="mdi mdi-chevron-down text-white text-3xl opacity-70"></i>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 bg-white overflow-hidden">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-5xl font-bold text-gray-800 mb-6 animate-fade-up">
                    Nossa <span class="text-gradient-tmcel">História</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto animate-fade-up" style="animation-delay: 0.2s;">
                    Uma jornada culinária que celebra os sabores autênticos de Moçambique
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="animate-slide-left">
                    <h3 class="text-3xl font-bold text-gray-800 mb-6">Tradição e Inovação</h3>
                    <p class="text-lg text-gray-600 mb-6 leading-relaxed">
                        Na Delícias & Serviços, combinamos receitas tradicionais com técnicas modernas para criar experiências gastronômicas únicas. Cada prato conta uma história, cada sabor desperta memórias.
                    </p>
                    <div class="space-y-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-6 h-6 bg-tmcel-blue rounded-full"></div>
                            <span class="text-gray-700">Ingredientes locais e frescos</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-6 h-6 bg-tmcel-red rounded-full"></div>
                            <span class="text-gray-700">Receitas tradicionais autênticas</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-6 h-6 bg-tmcel-light-blue rounded-full"></div>
                            <span class="text-gray-700">Preparação artesanal</span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6 animate-slide-right">
                    <div class="bg-gradient-to-br from-blue-100 to-blue-200 p-8 rounded-3xl hover-lift">
                        <i class="mdi mdi-chef-hat text-4xl text-tmcel-blue mb-4"></i>
                        <h4 class="text-xl font-bold text-gray-800 mb-2">Chefs Especialistas</h4>
                        <p class="text-gray-600">Mestres na arte culinária moçambicana</p>
                    </div>
                    <div class="bg-gradient-to-br from-red-100 to-red-200 p-8 rounded-3xl hover-lift mt-8">
                        <i class="mdi mdi-leaf text-4xl text-tmcel-red mb-4"></i>
                        <h4 class="text-xl font-bold text-gray-800 mb-2">100% Fresco</h4>
                        <p class="text-gray-600">Ingredientes selecionados diariamente</p>
                    </div>
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-8 rounded-3xl hover-lift">
                        <i class="mdi mdi-truck-fast text-4xl text-tmcel-light-blue mb-4"></i>
                        <h4 class="text-xl font-bold text-gray-800 mb-2">Entrega Rápida</h4>
                        <p class="text-gray-600">Até 30 minutos na sua porta</p>
                    </div>
                    <div class="bg-gradient-to-br from-red-50 to-red-100 p-8 rounded-3xl hover-lift mt-8">
                        <i class="mdi mdi-heart text-4xl text-tmcel-red mb-4"></i>
                        <h4 class="text-xl font-bold text-gray-800 mb-2">Feito com Amor</h4>
                        <p class="text-gray-600">Cada prato é uma obra de arte</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Menu Section -->
    <section id="menu" class="py-20 bg-gradient-to-br from-gray-50 to-gray-100">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-5xl font-bold text-gray-800 mb-6 animate-fade-up">
                    Nosso <span class="text-gradient-tmcel">Menu</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto animate-fade-up" style="animation-delay: 0.2s;">
                    Pratos tradicionais preparados com ingredientes frescos e muito carinho
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Dish Cards -->
                <div class="dish-card hover-lift animate-scale-in" style="animation-delay: 0.1s;">
                    <div class="dish-inner bg-white rounded-3xl overflow-hidden shadow-lg">
                        <div class="h-64 bg-gradient-to-br from-yellow-400 to-orange-500 flex items-center justify-center">
                            <i class="mdi mdi-food-drumstick text-white text-6xl"></i>
                        </div>
                        <div class="p-6">
                            <h3 class="text-2xl font-bold text-gray-800 mb-3">Moamba de Galinha</h3>
                            <p class="text-gray-600 mb-4">Prato tradicional angolano com óleo de palma, quiabo e galinha tenra</p>
                            <div class="flex justify-between items-center">
                                <span class="text-2xl font-bold text-tmcel-blue">1.250 MZN</span>
                                <button class="gradient-tmcel-primary text-white px-4 py-2 rounded-full hover:shadow-lg transition-all btn-modern">
                                    <i class="mdi mdi-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="dish-card hover-lift animate-scale-in" style="animation-delay: 0.2s;">
                    <div class="dish-inner bg-white rounded-3xl overflow-hidden shadow-lg">
                        <div class="h-64 bg-gradient-to-br from-green-400 to-teal-500 flex items-center justify-center">
                            <i class="mdi mdi-leaf text-white text-6xl"></i>
                        </div>
                        <div class="p-6">
                            <h3 class="text-2xl font-bold text-gray-800 mb-3">Matapa com Camarão</h3>
                            <p class="text-gray-600 mb-4">Folha de mandioca, amendoim e caril de camarão aromático</p>
                            <div class="flex justify-between items-center">
                                <span class="text-2xl font-bold text-tmcel-blue">1.500 MZN</span>
                                <button class="gradient-tmcel-primary text-white px-4 py-2 rounded-full hover:shadow-lg transition-all btn-modern">
                                    <i class="mdi mdi-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="dish-card hover-lift animate-scale-in" style="animation-delay: 0.3s;">
                    <div class="dish-inner bg-white rounded-3xl overflow-hidden shadow-lg">
                        <div class="h-64 bg-gradient-to-br from-blue-400 to-indigo-500 flex items-center justify-center">
                            <i class="mdi mdi-fish text-white text-6xl"></i>
                        </div>
                        <div class="p-6">
                            <h3 class="text-2xl font-bold text-gray-800 mb-3">Calulu de Peixe</h3>
                            <p class="text-gray-600 mb-4">Clássico angolano com peixe seco, vegetais e óleo de palma</p>
                            <div class="flex justify-between items-center">
                                <span class="text-2xl font-bold text-tmcel-blue">1.300 MZN</span>
                                <button class="gradient-tmcel-primary text-white px-4 py-2 rounded-full hover:shadow-lg transition-all btn-modern">
                                    <i class="mdi mdi-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="dish-card hover-lift animate-scale-in" style="animation-delay: 0.4s;">
                    <div class="dish-inner bg-white rounded-3xl overflow-hidden shadow-lg">
                        <div class="h-64 bg-gradient-to-br from-red-400 to-pink-500 flex items-center justify-center">
                            <i class="mdi mdi-grain text-white text-6xl"></i>
                        </div>
                        <div class="p-6">
                            <h3 class="text-2xl font-bold text-gray-800 mb-3">Xima com Caril</h3>
                            <p class="text-gray-600 mb-4">Massa de milho com cremoso caril de amendoim</p>
                            <div class="flex justify-between items-center">
                                <span class="text-2xl font-bold text-tmcel-blue">950 MZN</span>
                                <button class="gradient-tmcel-primary text-white px-4 py-2 rounded-full hover:shadow-lg transition-all btn-modern">
                                    <i class="mdi mdi-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="dish-card hover-lift animate-scale-in" style="animation-delay: 0.5s;">
                    <div class="dish-inner bg-white rounded-3xl overflow-hidden shadow-lg">
                        <div class="h-64 bg-gradient-to-br from-purple-400 to-indigo-500 flex items-center justify-center">
                            <i class="mdi mdi-food-turkey text-white text-6xl"></i>
                        </div>
                        <div class="p-6">
                            <h3 class="text-2xl font-bold text-gray-800 mb-3">Frango à Cafrial</h3>
                            <p class="text-gray-600 mb-4">Frango marinado e grelhado com especiarias especiais</p>
                            <div class="flex justify-between items-center">
                                <span class="text-2xl font-bold text-tmcel-blue">1.400 MZN</span>
                                <button class="gradient-tmcel-primary text-white px-4 py-2 rounded-full hover:shadow-lg transition-all btn-modern">
                                    <i class="mdi mdi-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="dish-card hover-lift animate-scale-in" style="animation-delay: 0.6s;">
                    <div class="dish-inner bg-white rounded-3xl overflow-hidden shadow-lg">
                        <div class="h-64 bg-gradient-to-br from-teal-400 to-cyan-500 flex items-center justify-center">
                            <i class="mdi mdi-fish text-white text-6xl"></i>
                        </div>
                        <div class="p-6">
                            <h3 class="text-2xl font-bold text-gray-800 mb-3">Mufete de Peixe</h3>
                            <p class="text-gray-600 mb-4">Peixe grelhado com batata doce, mandioca e molho especial</p>
                            <div class="flex justify-between items-center">
                                <span class="text-2xl font-bold text-tmcel-blue">1.600 MZN</span>
                                <button class="gradient-tmcel-primary text-white px-4 py-2 rounded-full hover:shadow-lg transition-all btn-modern">
                                    <i class="mdi mdi-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-16">
                <button class="bg-green-500 hover:bg-green-600 text-white px-8 py-4 rounded-full text-xl font-semibold hover:shadow-2xl transition-all duration-300 hover-lift btn-modern animate-glow">
                    <i class="mdi mdi-whatsapp mr-3"></i>Fazer Pedido via WhatsApp
                </button>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 gradient-bg text-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-5xl font-bold mb-6 animate-fade-up">
                    Entre em <span class="text-yellow-300">Contacto</span>
                </h2>
                <p class="text-xl opacity-90 max-w-3xl mx-auto animate-fade-up" style="animation-delay: 0.2s;">
                    Estamos aqui para tornar sua experiência gastronómica inesquecível
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center glass p-8 rounded-3xl hover-lift animate-scale-in" style="animation-delay: 0.1s;">
                    <i class="mdi mdi-map-marker text-4xl text-yellow-300 mb-4"></i>
                    <h3 class="text-xl font-bold mb-3">Localização</h3>
                    <p class="opacity-90">Rua da Felicidade, 123<br>Cidade do Sabor, Moçambique</p>
                </div>

                <div class="text-center glass p-8 rounded-3xl hover-lift animate-scale-in" style="animation-delay: 0.2s;">
                    <i class="mdi mdi-phone text-4xl text-yellow-300 mb-4"></i>
                    <h3 class="text-xl font-bold mb-3">Telefone</h3>
                    <p class="opacity-90">+258 84 123 4567</p>
                </div>

                <div class="text-center glass p-8 rounded-3xl hover-lift animate-scale-in" style="animation-delay: 0.3s;">
                    <i class="mdi mdi-email text-4xl text-yellow-300 mb-4"></i>
                    <h3 class="text-xl font-bold mb-3">Email</h3>
                    <p class="opacity-90">contacto@deliciaseservicos.co.mz</p>
                </div>

                <div class="text-center glass p-8 rounded-3xl hover-lift animate-scale-in" style="animation-delay: 0.4s;">
                    <i class="mdi mdi-clock-outline text-4xl text-yellow-300 mb-4"></i>
                    <h3 class="text-xl font-bold mb-3">Horário</h3>
                    <p class="opacity-90">Seg-Sex: 09:00-22:00<br>Sáb-Dom: 10:00-23:00</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-6">
            <div class="text-center">
                <div class="flex items-center justify-center space-x-3 mb-6">
                    <div class="w-12 h-12 gradient-tmcel-primary rounded-full flex items-center justify-center">
                        <i class="mdi mdi-food-variant text-white text-xl"></i>
                    </div>
                    <span class="text-2xl font-bold text-gradient-tmcel">
                        Delícias & Serviços
                    </span>
                </div>

                <p class="text-gray-400 mb-8">
                    Sabores autênticos que conectam corações e culturas
                </p>

                <div class="flex justify-center space-x-6 mb-8">
                    <a href="#" class="text-gray-400 hover:text-tmcel-blue transition-colors duration-300 hover-lift">
                        <i class="mdi mdi-facebook text-2xl"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-tmcel-red transition-colors duration-300 hover-lift">
                        <i class="mdi mdi-instagram text-2xl"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-tmcel-light-blue transition-colors duration-300 hover-lift">
                        <i class="mdi mdi-twitter text-2xl"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-green-500 transition-colors duration-300 hover-lift">
                        <i class="mdi mdi-whatsapp text-2xl"></i>
                    </a>
                </div>

                <div class="border-t border-gray-800 pt-8">
                    <p class="text-gray-400">
                        &copy; 2025 Delícias & Serviços. Todos os direitos reservados.
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.getElementById('mobileMenuBtn').addEventListener('click', function() {
            const mobileMenu = document.getElementById('mobileMenu');
            mobileMenu.classList.toggle('hidden');
        });

        // Scroll progress indicator
        window.addEventListener('scroll', function() {
            const scrollIndicator = document.getElementById('scrollIndicator');
            const scrolled = (window.scrollY / (document.documentElement.scrollHeight - window.innerHeight)) * 100;
            scrollIndicator.style.width = scrolled + '%';
        });

        // Navbar background on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('shadow-lg');
                navbar.style.background = 'rgba(255, 255, 255, 0.98)';
            } else {
                navbar.classList.remove('shadow-lg');
                navbar.style.background = 'rgba(255, 255, 255, 0.95)';
            }
        });

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });

                    // Close mobile menu if open
                    const mobileMenu = document.getElementById('mobileMenu');
                    mobileMenu.classList.add('hidden');
                }
            });
        });

        // Intersection Observer for animations
        const observerOptions = {
            root: null,
            rootMargin: '0px',
            threshold: 0.1
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fade-up');
                }
            });
        }, observerOptions);

        // Observe all sections for animations
        document.querySelectorAll('section').forEach(section => {
            observer.observe(section);
        });

        // Parallax effect on scroll
        window.addEventListener('scroll', function() {
            const scrolled = window.pageYOffset;
            const parallaxElements = document.querySelectorAll('.parallax');

            parallaxElements.forEach(element => {
                const speed = element.dataset.speed || 0.5;
                const yPos = -(scrolled * speed);
                element.style.transform = `translateY(${yPos}px)`;
            });
        });

        // Add loading animation on page load
        window.addEventListener('load', function() {
            document.body.classList.add('loaded');

            // Trigger hero animations
            const heroElements = document.querySelectorAll('#home .animate-fade-up');
            heroElements.forEach((element, index) => {
                setTimeout(() => {
                    element.style.opacity = '1';
                    element.style.transform = 'translateY(0)';
                }, index * 200);
            });
        });

        // Add hover effects to dish cards
        document.querySelectorAll('.dish-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px) scale(1.02)';
                this.style.transition = 'all 0.3s cubic-bezier(0.4, 0, 0.2, 1)';
            });

            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });

        // Add click animation to buttons
        document.querySelectorAll('button').forEach(button => {
            button.addEventListener('click', function() {
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = 'scale(1)';
                }, 150);
            });
        });

        // Floating animation for hero elements
        function createFloatingAnimation() {
            const floatingElements = document.querySelectorAll('.animate-float');
            floatingElements.forEach((element, index) => {
                element.style.animationDelay = `${index * 0.5}s`;
            });
        }

        // Initialize floating animations
        createFloatingAnimation();

        // WhatsApp integration
        function openWhatsApp() {
            const message = encodeURIComponent("Olá! Gostaria de fazer um pedido de Delícias e Serviços.");
            const whatsappURL = `https://wa.me/+258841234567?text=${message}`;
            window.open(whatsappURL, '_blank');
        }

        // Add WhatsApp functionality to buttons
        document.querySelectorAll('button').forEach(button => {
            if (button.textContent.includes('WhatsApp')) {
                button.addEventListener('click', openWhatsApp);
            }
        });

        // Add ripple effect to buttons
        function createRipple(event) {
            const button = event.currentTarget;
            const circle = document.createElement('span');
            const diameter = Math.max(button.clientWidth, button.clientHeight);
            const radius = diameter / 2;

            circle.style.width = circle.style.height = `${diameter}px`;
            circle.style.left = `${event.clientX - button.offsetLeft - radius}px`;
            circle.style.top = `${event.clientY - button.offsetTop - radius}px`;
            circle.classList.add('ripple');

            const ripple = button.getElementsByClassName('ripple')[0];
            if (ripple) {
                ripple.remove();
            }

            button.appendChild(circle);
        }

        // Apply ripple effect to all buttons
        document.querySelectorAll('button').forEach(button => {
            button.addEventListener('click', createRipple);
        });

        // Add CSS for ripple effect
        const style = document.createElement('style');
        style.textContent = `
            .ripple {
                position: absolute;
                border-radius: 50%;
                transform: scale(0);
                animation: ripple 600ms linear;
                background-color: rgba(255, 255, 255, 0.6);
            }
            
            @keyframes ripple {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
            
            button {
                position: relative;
                overflow: hidden;
            }
        `;
        document.head.appendChild(style);

        // TMCEL color animation for special elements
        function animateTMCELColors() {
            const specialElements = document.querySelectorAll('.animate-glow');
            specialElements.forEach(element => {
                let isBlue = true;
                setInterval(() => {
                    if (isBlue) {
                        element.style.boxShadow = '0 0 20px rgba(0, 102, 204, 0.3)';
                    } else {
                        element.style.boxShadow = '0 0 20px rgba(227, 30, 36, 0.3)';
                    }
                    isBlue = !isBlue;
                }, 3000);
            });
        }

        // Initialize TMCEL color animations
        animateTMCELColors();

        // Add dynamic gradient background change
        function rotateTMCELGradients() {
            const heroSection = document.querySelector('#home .absolute.inset-0.hero-gradient');
            let gradientIndex = 0;
            const gradients = [
                'linear-gradient(135deg, #0066CC 0%, #E31E24 50%, #4A90E2 100%)',
                'linear-gradient(135deg, #E31E24 0%, #0066CC 50%, #4A90E2 100%)',
                'linear-gradient(135deg, #4A90E2 0%, #0066CC 50%, #E31E24 100%)'
            ];

            setInterval(() => {
                if (heroSection) {
                    heroSection.style.background = gradients[gradientIndex];
                    gradientIndex = (gradientIndex + 1) % gradients.length;
                }
            }, 10000);
        }

        // Initialize gradient rotation
        rotateTMCELGradients();
    </script>
</body>

</html>