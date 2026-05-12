import 'dart:math' as math;
import 'dart:ui' as ui;
import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'MainNavigationScreen.dart';

class ScholarLoginScreen extends StatefulWidget {
  final String userType;
  final Color primaryColor;

  const ScholarLoginScreen({
    Key? key,
    required this.userType,
    required this.primaryColor,
  }) : super(key: key);

  @override
  State<ScholarLoginScreen> createState() => _ScholarLoginScreenState();
}

class _ScholarLoginScreenState extends State<ScholarLoginScreen>
    with TickerProviderStateMixin {
  late final AnimationController _mainController;
  late final AnimationController _pulseController;
  late final AnimationController _particleController;

  late final Animation<double> _fadeAnim;
  late final Animation<Offset> _slideAnim;
  late final Animation<double> _pulseAnim;
  late final Animation<double> _particleAnim;

  final _formKey = GlobalKey<FormState>();
  final _emailController = TextEditingController();
  final _passwordController = TextEditingController();

  bool _isLoading = false;
  bool _obscurePassword = true;

  // Premium Dark Palette
  static const Color _bg = Color(0xFF0A0A0A);
  static const Color _surface = Color(0xFF121212);
  static const Color _glass = Color(0xFF1C1C1E);
  static const Color _border = Color(0xFF2A2A2E);

  late Color _accent;
  late Color _accentDeep;

  @override
  void initState() {
    super.initState();

    _accent = widget.userType == 'Teacher'
        ? const Color(0xFF10B981)
        : const Color(0xFFB91C1C);
    _accentDeep = widget.userType == 'Teacher'
        ? const Color(0xFF059669)
        : const Color(0xFF991B1B);

    _mainController = AnimationController(vsync: this, duration: const Duration(milliseconds: 1800));
    _pulseController = AnimationController(vsync: this, duration: const Duration(milliseconds: 2800))..repeat(reverse: true);
    _particleController = AnimationController(vsync: this, duration: const Duration(seconds: 25))..repeat();

    _fadeAnim = Tween<double>(begin: 0.0, end: 1.0).animate(
      CurvedAnimation(parent: _mainController, curve: Curves.easeOutCubic),
    );

    _slideAnim = Tween<Offset>(begin: const Offset(0, 0.15), end: Offset.zero).animate(
      CurvedAnimation(parent: _mainController, curve: Curves.easeOutBack),
    );

    _pulseAnim = Tween<double>(begin: 0.85, end: 1.15).animate(_pulseController);
    _particleAnim = Tween<double>(begin: 0, end: 2 * math.pi).animate(_particleController);

    _mainController.forward();
  }

  @override
  void dispose() {
    _mainController.dispose();
    _pulseController.dispose();
    _particleController.dispose();
    _emailController.dispose();
    _passwordController.dispose();
    super.dispose();
  }


  void _submitForm() async {
    if (!_formKey.currentState!.validate()) return;

    HapticFeedback.heavyImpact();
    setState(() => _isLoading = true);

    await Future.delayed(const Duration(seconds: 2));

    setState(() => _isLoading = false);

    // Navigate to Main Navigation Screen
    Navigator.pushReplacement(
      context,
      MaterialPageRoute(
        builder: (context) => const MainNavigationScreen(),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    final size = MediaQuery.of(context).size;

    return Scaffold(
      backgroundColor: _bg,
      body: Stack(
        children: [
          // Background Effects
          _buildBackground(size),

          // Main Glass Card
          SafeArea(
            child: Center(
              child: FadeTransition(
                opacity: _fadeAnim,
                child: SlideTransition(
                  position: _slideAnim,
                  child: Container(
                    width: size.width * 0.88,
                    constraints: BoxConstraints(maxWidth: 420),
                    decoration: BoxDecoration(
                      color: _glass.withOpacity(0.75),
                      borderRadius: BorderRadius.circular(28),
                      border: Border.all(color: _border.withOpacity(0.6), width: 1.5),
                      boxShadow: [
                        BoxShadow(
                          color: Colors.black.withOpacity(0.6),
                          blurRadius: 40,
                          spreadRadius: -10,
                          offset: const Offset(0, 20),
                        ),
                      ],
                    ),
                    child: ClipRRect(
                      borderRadius: BorderRadius.circular(28),
                      child: BackdropFilter(
                        filter: ui.ImageFilter.blur(sigmaX: 20, sigmaY: 20),
                        child: Padding(
                          padding: const EdgeInsets.all(28),
                          child: Column(
                            mainAxisSize: MainAxisSize.min,
                            children: [
                              _buildHeader(),
                              const SizedBox(height: 32),
                              _buildForm(),
                              const SizedBox(height: 24),
                              _buildSubmitButton(),
                              _buildSocialLogin(),
                            ],
                          ),
                        ),
                      ),
                    ),
                  ),
                ),
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildBackground(Size size) {
    return Stack(
      children: [
        // Subtle mesh gradient
        Container(
          decoration: BoxDecoration(
            gradient: RadialGradient(
              center: Alignment.topCenter,
              radius: 1.2,
              colors: [_accent.withOpacity(0.08), Colors.transparent],
            ),
          ),
        ),
        // Animated particles
        AnimatedBuilder(
          animation: _particleAnim,
          builder: (_, __) => CustomPaint(
            size: Size.infinite,
            painter: _PremiumParticlePainter(
              angle: _particleAnim.value,
              accent: _accent,
            ),
          ),
        ),
      ],
    );
  }

  Widget _buildHeader() {
    return Row(
      children: [
        IconButton(
          onPressed: () => Navigator.pop(context),
          icon: const Icon(Icons.arrow_back_rounded, color: Colors.white70),
        ),
        const Spacer(),
        Column(
          children: [
            Text(
              widget.userType.toUpperCase(),
              style: const TextStyle(
                fontSize: 22,
                fontWeight: FontWeight.w800,
                letterSpacing: 3,
                color: Colors.white,
              ),
            ),
            Text(
              "SCHOLAR",
              style: TextStyle(
                fontSize: 11,
                letterSpacing: 4,
                color: _accent.withOpacity(0.7),
                fontWeight: FontWeight.w600,
              ),
            ),
          ],
        ),
        const Spacer(),
        AnimatedBuilder(
          animation: _pulseAnim,
          builder: (_, __) => Container(
            padding: const EdgeInsets.all(10),
            decoration: BoxDecoration(
              shape: BoxShape.circle,
              border: Border.all(color: _accent.withOpacity(0.3)),
              boxShadow: [
                BoxShadow(color: _accent.withOpacity(0.4 * _pulseAnim.value), blurRadius: 20),
              ],
            ),
            child: Icon(Icons.school_rounded, size: 28, color: _accent),
          ),
        ),
      ],
    );
  }


  Widget _buildForm() {
    return Form(
      key: _formKey,
      child: Column(
        children: [
          _glassTextField("Email", Icons.email_rounded, _emailController, TextInputType.emailAddress),
          const SizedBox(height: 20),
          _glassTextField("Password", Icons.lock_rounded, _passwordController, TextInputType.emailAddress, true, _obscurePassword, () => setState(() => _obscurePassword = !_obscurePassword)),
        ],
      ),
    );
  }

  Widget _glassTextField(String label, IconData icon, TextEditingController controller,
      [TextInputType? keyboardType, bool isPassword = false, bool obscure = false, VoidCallback? onObscureToggle]) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(label, style: const TextStyle(fontSize: 14, color: Colors.white70, fontWeight: FontWeight.w500)),
        const SizedBox(height: 8),
        Container(
          decoration: BoxDecoration(
            color: _surface.withOpacity(0.6),
            borderRadius: BorderRadius.circular(16),
            border: Border.all(color: _border.withOpacity(0.5)),
          ),
          child: TextFormField(
            controller: controller,
            obscureText: obscure,
            keyboardType: keyboardType,
            style: const TextStyle(color: Colors.white, fontSize: 16),
            decoration: InputDecoration(
              prefixIcon: Icon(icon, color: Colors.white54),
              suffixIcon: isPassword
                  ? IconButton(icon: Icon(obscure ? Icons.visibility_off : Icons.visibility, color: Colors.white54), onPressed: onObscureToggle)
                  : null,
              border: InputBorder.none,
              contentPadding: const EdgeInsets.symmetric(horizontal: 20, vertical: 18),
            ),
          ),
        ),
      ],
    );
  }

  Widget _buildSubmitButton() {
    return Container(
      width: double.infinity,
      height: 58,
      decoration: BoxDecoration(
        gradient: LinearGradient(colors: [_accent, _accentDeep]),
        borderRadius: BorderRadius.circular(18),
        boxShadow: [BoxShadow(color: _accent.withOpacity(0.5), blurRadius: 25, offset: const Offset(0, 8))],
      ),
      child: Material(
        color: Colors.transparent,
        child: InkWell(
          borderRadius: BorderRadius.circular(18),
          onTap: _isLoading ? null : _submitForm,
          child: Center(
            child: _isLoading
                ? const SizedBox(width: 24, height: 24, child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2.5))
                : Text(
                    "SIGN IN",
                    style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold, letterSpacing: 1.2),
                  ),
          ),
        ),
      ),
    );
  }

  Widget _buildSocialLogin() {
    return Column(
      children: [
        const SizedBox(height: 28),
        const Row(children: [Expanded(child: Divider(color: Colors.white24)), Padding(padding: EdgeInsets.symmetric(horizontal: 12), child: Text("Or continue with", style: TextStyle(color: Colors.white54))), Expanded(child: Divider(color: Colors.white24))]),
        const SizedBox(height: 20),
        Row(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            _socialButton(Icons.g_mobiledata, Colors.red),
            const SizedBox(width: 16),
            _socialButton(Icons.facebook, const Color(0xFF1877F2)),
            const SizedBox(width: 16),
            _socialButton(Icons.apple, Colors.white),
          ],
        ),
      ],
    );
  }

  Widget _socialButton(IconData icon, Color color) {
    return GestureDetector(
      onTap: () {},
      child: Container(
        padding: const EdgeInsets.all(14),
        decoration: BoxDecoration(
          color: _surface,
          shape: BoxShape.circle,
          border: Border.all(color: _border),
        ),
        child: Icon(icon, color: color, size: 28),
      ),
    );
  }
}

// Premium Particle Painter (more elegant)
class _PremiumParticlePainter extends CustomPainter {
  final double angle;
  final Color accent;

  _PremiumParticlePainter({required this.angle, required this.accent});

  @override
  void paint(Canvas canvas, Size size) {
    final paint = Paint()..style = PaintingStyle.fill;

    for (int i = 0; i < 28; i++) {
      final progress = (angle + i * 0.3) % (math.pi * 2);
      final x = size.width * (0.1 + 0.8 * (i % 7) / 7) + math.sin(progress) * 35;
      final y = size.height * (0.15 + 0.7 * (i ~/ 7) / 4) + math.cos(progress * 1.3) * 25;

      paint.color = accent.withOpacity(0.06 + 0.08 * math.sin(progress).abs());

      canvas.drawCircle(Offset(x, y), 1.8 + math.sin(i) * 0.6, paint);
    }
  }

  @override
  bool shouldRepaint(covariant _PremiumParticlePainter old) => old.angle != angle;
}