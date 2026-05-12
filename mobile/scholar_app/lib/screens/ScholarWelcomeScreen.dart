import 'dart:math' as math;
import 'dart:ui' as ui;
import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'ScholarLoginScreen.dart';

/// Scholar Welcome Screen — God Mode Design
/// Exact HTML to Flutter conversion with premium glassmorphic effects,
/// animated particle background, and multi-accent theme system.

class ScholarWelcomeScreen extends StatefulWidget {
  const ScholarWelcomeScreen({Key? key}) : super(key: key);

  @override
  State<ScholarWelcomeScreen> createState() => _ScholarWelcomeScreenState();
}

class _ScholarWelcomeScreenState extends State<ScholarWelcomeScreen>
    with TickerProviderStateMixin {
  
  // ─── Animation Controllers ────────────────────────────────────────────────
  late final AnimationController _fadeController;
  late final AnimationController _floatController;
  late final AnimationController _particleController;
  late final AnimationController _pulseController;
  
  // ─── Animations ───────────────────────────────────────────────────────────
  late final Animation<double> _imageFade;
  late final Animation<double> _brandFade;
  late final Animation<double> _chipsFade;
  late final Animation<double> _bottomFade;
  late final Animation<double> _floatAnim;
  late final Animation<double> _pulseAnim;
  late final Animation<double> _particleAnim;
  
  // ─── God Mode Color Palette ───────────────────────────────────────────────
  static const Color _black         = Color(0xFF000000);
  static const Color _s2            = Color(0xFF111111);
  static const Color _s3            = Color(0xFF181818);
  static const Color _s4            = Color(0xFF1E1E1E);
  static const Color _divider       = Color(0x12FFFFFF);
  static const Color _border        = Color(0x1AFFFFFF);
  static const Color _text          = Color(0xFFFFFFFF);
  static const Color _text2         = Color(0xB3FFFFFF);
  static const Color _text3         = Color(0x61FFFFFF);
  
  // Multi-accent palette
  static const Color _blue          = Color(0xFF3B82F6);
  static const Color _blueDark      = Color(0xFF1D4ED8);
  static const Color _blueGlow      = Color(0x593B82F6);
  
  static const Color _emerald       = Color(0xFF10B981);
  static const Color _emeraldGlow   = Color(0x4D10B981);
  
  static const Color _violet        = Color(0xFF8B5CF6);
  static const Color _violetDark    = Color(0xFF6D28D9);
  
  static const Color _amber         = Color(0xFFF59E0B);
  
  static const Color _crimson       = Color(0xFFB91C1C);
  static const Color _crimsonGlow   = Color(0x40B91C1C);
  
  @override
  void initState() {
    super.initState();
    
    SystemChrome.setSystemUIOverlayStyle(const SystemUiOverlayStyle(
      statusBarColor: Colors.transparent,
      statusBarIconBrightness: Brightness.light,
      systemNavigationBarColor: _black,
      systemNavigationBarIconBrightness: Brightness.light,
    ));
    
    // Initialize animation controllers
    _fadeController = AnimationController(
      vsync: this, 
      duration: const Duration(milliseconds: 1200)
    );
    _floatController = AnimationController(
      vsync: this, 
      duration: const Duration(milliseconds: 4000)
    )..repeat(reverse: true);
    _particleController = AnimationController(
      vsync: this, 
      duration: const Duration(seconds: 20)
    )..repeat();
    _pulseController = AnimationController(
      vsync: this, 
      duration: const Duration(milliseconds: 1800)
    )..repeat(reverse: true);
    
    // Staggered fade animations
    _imageFade = Tween<double>(begin: 0.0, end: 1.0).animate(
      CurvedAnimation(parent: _fadeController, curve: const Interval(0.0, 0.6, curve: Curves.easeOut))
    );
    _brandFade = Tween<double>(begin: 0.0, end: 1.0).animate(
      CurvedAnimation(parent: _fadeController, curve: const Interval(0.3, 0.9, curve: Curves.easeOut))
    );
    _chipsFade = Tween<double>(begin: 0.0, end: 1.0).animate(
      CurvedAnimation(parent: _fadeController, curve: const Interval(0.5, 1.0, curve: Curves.easeOut))
    );
    _bottomFade = Tween<double>(begin: 0.0, end: 1.0).animate(
      CurvedAnimation(parent: _fadeController, curve: const Interval(0.6, 1.0, curve: Curves.easeOut))
    );
    
    // Floating animation
    _floatAnim = Tween<double>(begin: 0.0, end: 1.0).animate(_floatController);
    
    // Pulse animation for live indicator
    _pulseAnim = Tween<double>(begin: 0.4, end: 1.0).animate(_pulseController);
    
    // Particle animation
    _particleAnim = Tween<double>(begin: 0.0, end: 2 * math.pi).animate(_particleController);
    
    // Start animations
    _fadeController.forward();
  }
  
  @override
  void dispose() {
    _fadeController.dispose();
    _floatController.dispose();
    _particleController.dispose();
    _pulseController.dispose();
    super.dispose();
  }
  
  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: _black,
      body: Stack(
        children: [
          // Animated particle background
          _buildParticleBackground(),
          
          // Main content
          SafeArea(
            child: Column(
              children: [
                // Status bar
                _buildStatusBar(),
                
                // Hero section
                Expanded(
                  child: Column(
                    children: [
                      // Image strip with campus photo
                      _buildImageStrip(),
                      
                      const SizedBox(height: 28),
                      
                      // Brand block
                      _buildBrandBlock(),
                    ],
                  ),
                ),
                
                // Bottom panel
                _buildBottomPanel(),
              ],
            ),
          ),
        ],
      ),
    );
  }
  
  // ─── Status Bar ───────────────────────────────────────────────────────────
  Widget _buildStatusBar() {
    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 14),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          const Text(
            '9:41',
            style: TextStyle(
              fontSize: 12,
              fontWeight: FontWeight.w600,
              color: _text2,
              letterSpacing: 0.3,
            ),
          ),
          Row(
            children: [
              // Signal bars
              Icon(Icons.signal_cellular_alt_rounded, size: 16, color: _text2),
              const SizedBox(width: 6),
              // WiFi
              Icon(Icons.wifi_rounded, size: 16, color: _text2),
              const SizedBox(width: 6),
              // Battery
              Icon(Icons.battery_full_rounded, size: 16, color: _text2),
            ],
          ),
        ],
      ),
    );
  }
  
  // ─── Particle Background ───────────────────────────────────────────────────
  Widget _buildParticleBackground() {
    return AnimatedBuilder(
      animation: _particleAnim,
      builder: (_, __) => CustomPaint(
        size: Size.infinite,
        painter: _GodModeParticlePainter(
          angle: _particleAnim.value,
          colors: [_blue, _violet, _emerald, _amber, _crimson],
        ),
      ),
    );
  }
  
  // ─── Image Strip ────────────────────────────────────────────────────────
  Widget _buildImageStrip() {
    return FadeTransition(
      opacity: _imageFade,
      child: SlideTransition(
        position: Tween<Offset>(
          begin: const Offset(0, 0.3),
          end: Offset.zero,
        ).animate(CurvedAnimation(
          parent: _fadeController,
          curve: const Interval(0.0, 0.6, curve: Curves.easeOutCubic),
        )),
        child: Container(
          width: double.infinity,
          height: 210,
          margin: const EdgeInsets.symmetric(horizontal: 28),
          decoration: BoxDecoration(
            borderRadius: BorderRadius.circular(24),
            boxShadow: [
              BoxShadow(
                color: _blueGlow,
                blurRadius: 40,
                spreadRadius: 0,
              ),
              BoxShadow(
                color: Colors.black.withOpacity(0.7),
                blurRadius: 60,
                offset: const Offset(0, 20),
              ),
            ],
          ),
          child: ClipRRect(
            borderRadius: BorderRadius.circular(24),
            child: Stack(
              children: [
                // Background image (placeholder)
                Container(
                  decoration: BoxDecoration(
                    gradient: LinearGradient(
                      begin: Alignment.topLeft,
                      end: Alignment.bottomRight,
                      colors: [
                        _s2,
                        _s3,
                        _s4,
                      ],
                    ),
                  ),
                ),
                
                // Image overlay gradient
                Container(
                  decoration: BoxDecoration(
                    gradient: LinearGradient(
                      begin: const Alignment(-0.8, -1.0),
                      end: const Alignment(0.8, 1.0),
                      colors: [
                        Colors.transparent,
                        Colors.black.withOpacity(0.3),
                        Colors.black.withOpacity(0.72),
                      ],
                    ),
                  ),
                ),
                
                // Live badge
                Positioned(
                  top: 14,
                  left: 14,
                  child: _buildLiveBadge(),
                ),
                
                // Stats chips
                Positioned(
                  bottom: 14,
                  right: 14,
                  child: _buildStatsChips(),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }
  
  // Live badge with pulsing dot
  Widget _buildLiveBadge() {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 5),
      decoration: BoxDecoration(
        color: Colors.black.withOpacity(0.6),
        border: Border.all(color: _border),
        borderRadius: BorderRadius.circular(20),
      ),
      child: ClipRRect(
        borderRadius: BorderRadius.circular(20),
        child: BackdropFilter(
          filter: ui.ImageFilter.blur(sigmaX: 12, sigmaY: 12),
          child: Row(
            mainAxisSize: MainAxisSize.min,
            children: [
              AnimatedBuilder(
                animation: _pulseAnim,
                builder: (_, __) => Container(
                  width: 6,
                  height: 6,
                  decoration: BoxDecoration(
                    color: _emerald,
                    shape: BoxShape.circle,
                    boxShadow: [
                      BoxShadow(
                        color: _emerald.withOpacity(_pulseAnim.value),
                        blurRadius: 4,
                      ),
                    ],
                  ),
                ),
              ),
              const SizedBox(width: 6),
              const Text(
                'LIVE SESSION',
                style: TextStyle(
                  fontSize: 10,
                  fontWeight: FontWeight.w600,
                  color: _emerald,
                  letterSpacing: 1.5,
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
  
  // Stats chips
  Widget _buildStatsChips() {
    return Row(
      mainAxisSize: MainAxisSize.min,
      children: [
        _buildStatChip('1,240', 'Students'),
        const SizedBox(width: 8),
        _buildStatChip('84', 'Faculty'),
        const SizedBox(width: 8),
        _buildStatChip('98%', 'Attend.'),
      ],
    );
  }
  
  Widget _buildStatChip(String value, String label) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
      decoration: BoxDecoration(
        color: Colors.black.withOpacity(0.58),
        border: Border.all(color: _border),
        borderRadius: BorderRadius.circular(10),
      ),
      child: ClipRRect(
        borderRadius: BorderRadius.circular(10),
        child: BackdropFilter(
          filter: ui.ImageFilter.blur(sigmaX: 12, sigmaY: 12),
          child: Column(
            children: [
              Text(
                value,
                style: const TextStyle(
                  fontSize: 13,
                  fontWeight: FontWeight.w700,
                  color: _text,
                  height: 1.1,
                ),
              ),
              const SizedBox(height: 2),
              Text(
                label,
                style: const TextStyle(
                  fontSize: 8.5,
                  color: _text3,
                  fontWeight: FontWeight.w500,
                  letterSpacing: 0.5,
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
  
  // ─── Brand Block ───────────────────────────────────────────────────────────
  Widget _buildBrandBlock() {
    return FadeTransition(
      opacity: _brandFade,
      child: SlideTransition(
        position: Tween<Offset>(
          begin: const Offset(0, 0.3),
          end: Offset.zero,
        ).animate(CurvedAnimation(
          parent: _fadeController,
          curve: const Interval(0.3, 0.9, curve: Curves.easeOutCubic),
        )),
        child: Column(
          children: [
            // Logo ring
            _buildLogoRing(),
            
            const SizedBox(height: 14),
            
            // Wordmark
            _buildWordmark(),
            
            const SizedBox(height: 14),
            
            // Tagline pill
            _buildTaglinePill(),
            
            const SizedBox(height: 4),
            
            // Feature chips
            _buildFeatureChips(),
          ],
        ),
      ),
    );
  }
  
  // Floating logo ring
  Widget _buildLogoRing() {
    return AnimatedBuilder(
      animation: _floatAnim,
      builder: (_, __) => Transform.translate(
        offset: Offset(0, -5 * _floatAnim.value),
        child: Container(
          width: 72,
          height: 72,
          decoration: BoxDecoration(
            color: _s3,
            border: Border.all(color: _border),
            borderRadius: BorderRadius.circular(22),
            boxShadow: [
              BoxShadow(
                color: _blueGlow,
                blurRadius: 32,
              ),
              BoxShadow(
                color: Colors.black.withOpacity(0.6),
                blurRadius: 24,
                offset: const Offset(0, 8),
              ),
            ],
          ),
          child: Stack(
            children: [
              // Gradient border effect
              Positioned.fill(
                child: Container(
                  decoration: BoxDecoration(
                    borderRadius: BorderRadius.circular(23),
                    gradient: const LinearGradient(
                      begin: Alignment.topLeft,
                      end: Alignment.bottomRight,
                      colors: [
                        Color(0x803B82F6),
                        Color(0x4D8B5CF6),
                        Colors.transparent,
                      ],
                      stops: [0.0, 0.5, 0.6],
                    ),
                  ),
                ),
              ),
              
              // Logo icon
              const Center(
                child: Icon(
                  Icons.school_rounded,
                  size: 30,
                  color: _text,
                  shadows: [
                    Shadow(
                      color: _blue,
                      blurRadius: 10,
                    ),
                  ],
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
  
  // Gradient wordmark
  Widget _buildWordmark() {
    return ShaderMask(
      shaderCallback: (bounds) => const LinearGradient(
        colors: [
          Color(0xFFFFFFFF),
          Color(0xFFA5B4FC),
          Color(0xFFC4B5FD),
          Color(0xFFFFFFFF),
        ],
        stops: [0.0, 0.4, 0.7, 1.0],
      ).createShader(bounds),
      child: const Text(
        'SCHOLAR',
        style: TextStyle(
          fontSize: 38,
          fontWeight: FontWeight.w700,
          letterSpacing: 7,
          color: Colors.white,
          height: 1,
        ),
      ),
    );
  }
  
  // Tagline pill
  Widget _buildTaglinePill() {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 5),
      decoration: BoxDecoration(
        color: _s3,
        border: Border.all(color: _border),
        borderRadius: BorderRadius.circular(20),
      ),
      child: const Text(
        'School Management System',
        style: TextStyle(
          fontSize: 9.5,
          fontWeight: FontWeight.w600,
          color: _text3,
          letterSpacing: 2.2,
        ),
      ),
    );
  }
  
  // Feature chips row
  Widget _buildFeatureChips() {
    return FadeTransition(
      opacity: _chipsFade,
      child: Row(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          _buildChip('Attendance', _emerald),
          const SizedBox(width: 8),
          _buildChip('Gradebook', _blue),
          const SizedBox(width: 8),
          _buildChip('Analytics', _violet),
        ],
      ),
    );
  }
  
  Widget _buildChip(String label, Color dotColor) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
      decoration: BoxDecoration(
        color: _s3,
        border: Border.all(color: _border),
        borderRadius: BorderRadius.circular(10),
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Container(
            width: 5,
            height: 5,
            decoration: BoxDecoration(
              color: dotColor,
              shape: BoxShape.circle,
            ),
          ),
          const SizedBox(width: 5),
          Text(
            label,
            style: const TextStyle(
              fontSize: 10,
              color: _text2,
              fontWeight: FontWeight.w500,
              letterSpacing: 0.3,
            ),
          ),
        ],
      ),
    );
  }
  
  // ─── Bottom Panel ─────────────────────────────────────────────────────────
  Widget _buildBottomPanel() {
    return FadeTransition(
      opacity: _bottomFade,
      child: SlideTransition(
        position: Tween<Offset>(
          begin: const Offset(0, 0.3),
          end: Offset.zero,
        ).animate(CurvedAnimation(
          parent: _fadeController,
          curve: const Interval(0.6, 1.0, curve: Curves.easeOutCubic),
        )),
        child: Container(
          padding: const EdgeInsets.fromLTRB(20, 0, 20, 28),
          child: Column(
            children: [
              // Welcome card
              _buildWelcomeCard(),
              
              const SizedBox(height: 10),
              
              // Role buttons
              _buildRoleButtons(),
              
              const SizedBox(height: 10),
              
              // Divider
              _buildDivider(),
              
              const SizedBox(height: 10),
              
              // Guest link
              _buildGuestLink(),
              
              // Footer
              _buildFooter(),
            ],
          ),
        ),
      ),
    );
  }
  
  // Welcome card with accent bar
  Widget _buildWelcomeCard() {
    return Container(
      padding: const EdgeInsets.all(18),
      decoration: BoxDecoration(
        color: _s2,
        border: Border.all(color: _border),
        borderRadius: BorderRadius.circular(18),
      ),
      child: Row(
        children: [
          // Accent bar
          Container(
            width: 3,
            height: 32,
            decoration: BoxDecoration(
              gradient: const LinearGradient(
                begin: Alignment.topCenter,
                end: Alignment.bottomCenter,
                colors: [_blue, _violet],
              ),
              borderRadius: BorderRadius.circular(3),
            ),
          ),
          
          const SizedBox(width: 12),
          
          // Text content
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text(
                  'Good morning, Scholar',
                  style: TextStyle(
                    fontSize: 14,
                    fontWeight: FontWeight.w600,
                    color: _text,
                    letterSpacing: 0.1,
                  ),
                ),
                const SizedBox(height: 2),
                Text(
                  'Choose your access role to continue',
                  style: TextStyle(
                    fontSize: 11,
                    color: _text3,
                    fontWeight: FontWeight.w400,
                  ),
                ),
              ],
            ),
          ),
          
          // Avatar
          Container(
            width: 34,
            height: 34,
            decoration: BoxDecoration(
              gradient: const LinearGradient(
                begin: Alignment.topLeft,
                end: Alignment.bottomRight,
                colors: [_blueDark, _violetDark],
              ),
              shape: BoxShape.circle,
              boxShadow: [
                BoxShadow(
                  color: _blueGlow,
                  blurRadius: 14,
                ),
              ],
            ),
            child: const Icon(
              Icons.school_rounded,
              size: 14,
              color: _text,
            ),
          ),
        ],
      ),
    );
  }
  
  // Role buttons (2 column)
  Widget _buildRoleButtons() {
    return Row(
      children: [
        // Teacher button
        Expanded(
          child: _buildRoleButton(
            'Teacher',
            'Login Portal',
            'Staff',
            Icons.person_rounded,
            [
              const Color(0xFF0D2B20),
              const Color(0xFF0A3A28),
              const Color(0xFF065F46),
            ],
            _emeraldGlow,
            'Teacher',
          ),
        ),
        
        const SizedBox(width: 10),
        
        // Admin button
        Expanded(
          child: _buildRoleButton(
            'Admin',
            'Control Panel',
            'Admin',
            Icons.admin_panel_settings_rounded,
            [
              const Color(0xFF1C1917),
              const Color(0xFF292524),
              const Color(0xFF44403C),
            ],
            _crimsonGlow,
            'Admin',
          ),
        ),
      ],
    );
  }
  
  // Individual role button
  Widget _buildRoleButton(
    String label,
    String subtext,
    String badge,
    IconData icon,
    List<Color> gradientColors,
    Color glowColor,
    String userType,
  ) {
    return GestureDetector(
      onTap: () => _navigateToLogin(userType),
      child: Container(
        height: 80,
        decoration: BoxDecoration(
          gradient: LinearGradient(
            begin: const Alignment(-0.8, -1.0),
            end: const Alignment(0.8, 1.0),
            colors: gradientColors,
          ),
          border: Border.all(color: _border),
          borderRadius: BorderRadius.circular(18),
          boxShadow: [
            BoxShadow(
              color: glowColor,
              blurRadius: 24,
            ),
          ],
        ),
        child: Stack(
          children: [
            // Shine effect
            Positioned(
              top: 0,
              left: 0,
              right: 0,
              height: 1,
              child: Container(
                decoration: BoxDecoration(
                  gradient: LinearGradient(
                    colors: [
                      Colors.transparent,
                      Colors.white.withOpacity(0.3),
                      Colors.transparent,
                    ],
                  ),
                ),
              ),
            ),
            
            // Background icon
            Positioned(
              top: -8,
              right: -8,
              child: Icon(
                icon,
                size: 52,
                color: Colors.white.withOpacity(0.12),
              ),
            ),
            
            // Badge
            Positioned(
              top: 10,
              right: 10,
              child: Container(
                padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
                decoration: BoxDecoration(
                  color: Colors.black.withOpacity(0.35),
                  border: Border.all(color: Colors.white.withOpacity(0.15)),
                  borderRadius: BorderRadius.circular(8),
                ),
                child: ClipRRect(
                  borderRadius: BorderRadius.circular(8),
                  child: BackdropFilter(
                    filter: ui.ImageFilter.blur(sigmaX: 6, sigmaY: 6),
                    child: Text(
                      badge,
                      style: const TextStyle(
                        fontSize: 8.5,
                        fontWeight: FontWeight.w700,
                        color: Color(0xD9FFFFFF),
                        letterSpacing: 0.8,
                      ),
                    ),
                  ),
                ),
              ),
            ),
            
            // Arrow button
            Positioned(
              bottom: 13,
              right: 13,
              child: Container(
                width: 22,
                height: 22,
                decoration: BoxDecoration(
                  color: Colors.white.withOpacity(0.15),
                  shape: BoxShape.circle,
                ),
                child: const Icon(
                  Icons.arrow_forward_ios_rounded,
                  size: 10,
                  color: Colors.white,
                ),
              ),
            ),
            
            // Text content
            Positioned(
              bottom: 13,
              left: 15,
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                mainAxisSize: MainAxisSize.min,
                children: [
                  Text(
                    label,
                    style: const TextStyle(
                      fontSize: 13.5,
                      fontWeight: FontWeight.w700,
                      color: Colors.white,
                      letterSpacing: 0.2,
                    ),
                  ),
                  const SizedBox(height: 3),
                  Text(
                    subtext,
                    style: TextStyle(
                      fontSize: 9,
                      fontWeight: FontWeight.w500,
                      color: Colors.white.withOpacity(0.65),
                      letterSpacing: 0.3,
                    ),
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }
  
  // Divider with "or" text
  Widget _buildDivider() {
    return Row(
      children: [
        Expanded(
          child: Container(
            height: 1,
            color: _divider,
          ),
        ),
        const SizedBox(width: 10),
        const Text(
          'or',
          style: TextStyle(
            fontSize: 9.5,
            color: _text3,
            fontWeight: FontWeight.w500,
            letterSpacing: 1,
          ),
        ),
        const SizedBox(width: 10),
        Expanded(
          child: Container(
            height: 1,
            color: _divider,
          ),
        ),
      ],
    );
  }
  
  // Guest support link
  Widget _buildGuestLink() {
    return GestureDetector(
      onTap: () {
        // Handle support contact
      },
      child: Text.rich(
        TextSpan(
          children: [
            TextSpan(
              text: 'Having trouble? ',
              style: TextStyle(
                fontSize: 11,
                color: _text3,
                fontWeight: FontWeight.w500,
              ),
            ),
            TextSpan(
              text: 'Contact Support',
              style: const TextStyle(
                fontSize: 11,
                color: _blue,
                fontWeight: FontWeight.w600,
              ),
            ),
          ],
        ),
        textAlign: TextAlign.center,
      ),
    );
  }
  
  // Footer
  Widget _buildFooter() {
    return Row(
      mainAxisAlignment: MainAxisAlignment.center,
      children: [
        const Text(
          ' 2025 SCHOLAR',
          style: TextStyle(
            fontSize: 9.5,
            color: _text3,
            letterSpacing: 0.8,
          ),
        ),
        Container(
          width: 3,
          height: 3,
          margin: const EdgeInsets.symmetric(horizontal: 6),
          decoration: BoxDecoration(
            color: _divider,
            shape: BoxShape.circle,
          ),
        ),
        const Text(
          'EMPOWERING EDUCATION',
          style: TextStyle(
            fontSize: 9.5,
            color: _text3,
            letterSpacing: 0.8,
          ),
        ),
      ],
    );
  }
  
  // Navigation to login screen
  void _navigateToLogin(String userType) {
    HapticFeedback.lightImpact();
    Navigator.push(
      context,
      MaterialPageRoute(
        builder: (context) => ScholarLoginScreen(
          userType: userType,
          primaryColor: userType == 'Teacher' ? _emerald : _crimson,
        ),
      ),
    );
  }
}

// ─── God Mode Particle Painter ───────────────────────────────────────────────
class _GodModeParticlePainter extends CustomPainter {
  final double angle;
  final List<Color> colors;
  
  _GodModeParticlePainter({required this.angle, required this.colors});
  
  static List<_Particle> createParticles(List<Color> colors) {
    return List.generate(36, (i) {
      final r = math.Random(i * 17 + 3);
      final c = colors[r.nextInt(colors.length)];
      return _Particle(
        x: r.nextDouble(),
        y: r.nextDouble(),
        vx: (r.nextDouble() - 0.5) * 0.28,
        vy: (r.nextDouble() - 0.5) * 0.28,
        r: r.nextDouble() * 1.6 + 0.4,
        a: r.nextDouble() * 0.3 + 0.05,
        c: c,
        pa: r.nextDouble() * math.pi * 2,
        ps: r.nextDouble() * 0.018 + 0.006,
      );
    });
  }

  static final List<_Particle> _particles = [];
  
  @override
  void paint(Canvas canvas, Size size) {
    if (_particles.isEmpty) {
      _particles.addAll(createParticles(colors));
    }
    // Subtle grid dots
    final dotPaint = Paint()
      ..color = const Color(0x08FFFFFF)
      ..style = PaintingStyle.fill;
    
    const step = 40.0;
    for (double gx = step; gx < size.width; gx += step) {
      for (double gy = step; gy < size.height; gy += step) {
        canvas.drawCircle(Offset(gx, gy), 0.8, dotPaint);
      }
    }
    
    // Connection lines
    for (int i = 0; i < _particles.length; i++) {
      for (int j = i + 1; j < _particles.length; j++) {
        final p = _particles[i];
        final q = _particles[j];
        final dx = p.x * size.width - q.x * size.width;
        final dy = p.y * size.height - q.y * size.height;
        final dist = math.sqrt(dx * dx + dy * dy);
        
        if (dist < 110) {
          final op = (1 - dist / 110) * 0.08;
          final linePaint = Paint()
            ..color = Color.fromRGBO(
              p.c.red,
              p.c.green,
              p.c.blue,
              op,
            )
            ..strokeWidth = 0.6
            ..style = PaintingStyle.stroke;
          
          canvas.drawLine(
            Offset(p.x * size.width, p.y * size.height),
            Offset(q.x * size.width, q.y * size.height),
            linePaint,
          );
        }
      }
    }
    
    // Particles
    for (final p in _particles) {
      p.pa += p.ps;
      final x = p.x * size.width + math.sin(p.pa) * 15;
      final y = p.y * size.height + math.cos(p.pa) * 12;
      
      // Glow
      final glowPaint = Paint()
        ..shader = RadialGradient(
          colors: [
            Color.fromRGBO(p.c.red, p.c.green, p.c.blue, p.a),
            Color.fromRGBO(p.c.red, p.c.green, p.c.blue, 0),
          ],
        ).createShader(Rect.fromCircle(center: Offset(x, y), radius: p.r * 5))
        ..style = PaintingStyle.fill;
      
      canvas.drawCircle(Offset(x, y), p.r * 5, glowPaint);
      
      // Core dot
      final corePaint = Paint()
        ..color = Color.fromRGBO(
          p.c.red,
          p.c.green,
          p.c.blue,
          math.min(p.a * 2.5, 0.9),
        )
        ..style = PaintingStyle.fill;
      
      canvas.drawCircle(Offset(x, y), p.r, corePaint);
    }
  }
  
  @override
  bool shouldRepaint(_GodModeParticlePainter old) => old.angle != angle;
}

class _Particle {
  double x, y, vx, vy, r, a, pa, ps;
  Color c;
  
  _Particle({
    required this.x, required this.y,
    required this.vx, required this.vy,
    required this.r, required this.a,
    required this.pa, required this.ps,
    required this.c,
  });
}
