import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'AttendanceScreen.dart';
import 'TimeTableScreen.dart';
import 'StudentsScreen.dart';
import 'SettingsScreen.dart';
import 'ChatScreen.dart';
import 'ProfileScreen.dart';

/// Home Screen - God Mode UI with Time Table, Students, and Settings
/// Features: Stunning gradients, glass morphism, animated cards, premium feel

class HomeScreen extends StatefulWidget {
  const HomeScreen({Key? key}) : super(key: key);

  @override
  State<HomeScreen> createState() => _HomeScreenState();
}

class _HomeScreenState extends State<HomeScreen>
    with TickerProviderStateMixin {
  // God Mode Color Palette
  static const Color _bg = Color(0xFF0A0A0F);
  static const Color _surface = Color(0xFF1A1A2E);
  static const Color _glass = Color(0x1AFFFFFF);
  static const Color _accent1 = Color(0xFF00D9FF);
  static const Color _accent2 = Color(0xFFFF006E);
  static const Color _accent3 = Color(0xFF8B5CF6);
  static const Color _accent4 = Color(0xFF10B981);
  static const Color _text = Color(0xFFFFFFFF);
  static const Color _text2 = Color(0xFFB8B8D0);
  
  late AnimationController _glowController;
  late AnimationController _cardController;
  late Animation<double> _glowAnimation;
  late Animation<double> _cardAnimation;
  
  @override
  void initState() {
    super.initState();
    _initializeAnimations();
  }
  
  void _initializeAnimations() {
    _glowController = AnimationController(
      duration: const Duration(seconds: 3),
      vsync: this,
    );
    
    _cardController = AnimationController(
      duration: const Duration(milliseconds: 800),
      vsync: this,
    );
    
    _glowAnimation = Tween<double>(
      begin: 0.3,
      end: 1.0,
    ).animate(CurvedAnimation(
      parent: _glowController,
      curve: Curves.easeInOut,
    ));
    
    _cardAnimation = Tween<double>(
      begin: 0.0,
      end: 1.0,
    ).animate(CurvedAnimation(
      parent: _cardController,
      curve: Curves.elasticOut,
    ));
    
    _glowController.repeat(reverse: true);
    _cardController.forward();
  }
  
  @override
  void dispose() {
    _glowController.dispose();
    _cardController.dispose();
    super.dispose();
  }
  
  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: _bg,
      body: Stack(
        children: [
          // Animated background gradient
          _buildAnimatedBackground(),
          
          // Main content
          SafeArea(
            child: Column(
              children: [
                // Header
                _buildHeader(),
                
                // Welcome section
                _buildWelcomeSection(),
                
                // Quick stats
                _buildQuickStats(),
                
                // Main grid
                Expanded(
                  child: _buildMainGrid(),
                ),
                
                // Bottom navigation
                _buildBottomNav(),
              ],
            ),
          ),
        ],
      ),
    );
  }
  
  Widget _buildAnimatedBackground() {
    return AnimatedBuilder(
      animation: _glowAnimation,
      builder: (context, child) {
        return Container(
          decoration: BoxDecoration(
            gradient: RadialGradient(
              center: Alignment.topRight,
              radius: 1.5,
              colors: [
                _accent1.withOpacity(0.1 * _glowAnimation.value),
                _accent3.withOpacity(0.05 * _glowAnimation.value),
                _accent2.withOpacity(0.03 * _glowAnimation.value),
                _bg,
              ],
            ),
          ),
        );
      },
    );
  }
  
  Widget _buildHeader() {
    return Container(
      padding: const EdgeInsets.all(20),
      child: Row(
        children: [
          // Logo with glow
          Container(
            width: 50,
            height: 50,
            decoration: BoxDecoration(
              gradient: LinearGradient(
                colors: [_accent1, _accent3],
                begin: Alignment.topLeft,
                end: Alignment.bottomRight,
              ),
              borderRadius: BorderRadius.circular(16),
              boxShadow: [
                BoxShadow(
                  color: _accent1.withOpacity(0.5),
                  blurRadius: 20,
                  spreadRadius: 2,
                ),
              ],
            ),
            child: const Icon(
              Icons.school_rounded,
              color: Colors.white,
              size: 24,
            ),
          ),
          
          const SizedBox(width: 16),
          
          // App title
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text(
                  'SCHOLAR',
                  style: TextStyle(
                    fontSize: 24,
                    fontWeight: FontWeight.w900,
                    color: _text,
                    letterSpacing: 2,
                  ),
                ),
                Text(
                  'Teacher Dashboard',
                  style: TextStyle(
                    fontSize: 14,
                    color: _text2,
                    fontWeight: FontWeight.w500,
                  ),
                ),
              ],
            ),
          ),
          
          // Notification bell with badge
          Container(
            width: 45,
            height: 45,
            decoration: BoxDecoration(
              color: _glass,
              borderRadius: BorderRadius.circular(16),
              border: Border.all(
                color: Colors.white.withOpacity(0.1),
                width: 1,
              ),
            ),
            child: Stack(
              children: [
                Center(
                  child: Icon(
                    Icons.notifications_rounded,
                    color: _accent1,
                    size: 22,
                  ),
                ),
                Positioned(
                  top: 8,
                  right: 8,
                  child: Container(
                    width: 8,
                    height: 8,
                    decoration: BoxDecoration(
                      color: _accent2,
                      shape: BoxShape.circle,
                      boxShadow: [
                        BoxShadow(
                          color: _accent2,
                          blurRadius: 8,
                        ),
                      ],
                    ),
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
  
  Widget _buildWelcomeSection() {
    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 20),
      child: Container(
        padding: const EdgeInsets.all(24),
        decoration: BoxDecoration(
          gradient: LinearGradient(
            colors: [
              _glass,
              _glass.withOpacity(0.5),
            ],
            begin: Alignment.topLeft,
            end: Alignment.bottomRight,
          ),
          borderRadius: BorderRadius.circular(24),
          border: Border.all(
            color: Colors.white.withOpacity(0.1),
            width: 1,
          ),
        ),
        child: Row(
          children: [
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    'Welcome Back,',
                    style: TextStyle(
                      fontSize: 16,
                      color: _text2,
                      fontWeight: FontWeight.w500,
                    ),
                  ),
                  const Text(
                    'Mr. Anderson',
                    style: TextStyle(
                      fontSize: 28,
                      fontWeight: FontWeight.w900,
                      color: _text,
                    ),
                  ),
                  const SizedBox(height: 8),
                  Text(
                    'Ready to inspire today?',
                    style: TextStyle(
                      fontSize: 14,
                      color: _text2,
                      fontWeight: FontWeight.w400,
                    ),
                  ),
                ],
              ),
            ),
            
            // Avatar with gradient border
            Container(
              width: 70,
              height: 70,
              decoration: BoxDecoration(
                shape: BoxShape.circle,
                border: Border.all(
                  color: _accent1,
                  width: 3,
                ),
                boxShadow: [
                  BoxShadow(
                    color: _accent1.withOpacity(0.5),
                    blurRadius: 20,
                  ),
                ],
              ),
              child: Container(
                decoration: BoxDecoration(
                  shape: BoxShape.circle,
                  border: Border.all(
                    color: _bg,
                    width: 2,
                  ),
                ),
                child: ClipOval(
                  child: Container(
                    color: _accent3,
                    child: Icon(
                      Icons.person_rounded,
                      color: _text,
                      size: 30,
                    ),
                  ),
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }
  
  Widget _buildQuickStats() {
    return Padding(
      padding: const EdgeInsets.all(20),
      child: Row(
        children: [
          Expanded(
            child: _buildStatCard(
              'Classes',
              '6',
              Icons.class_rounded,
              _accent1,
            ),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: _buildStatCard(
              'Students',
              '248',
              Icons.people_rounded,
              _accent2,
            ),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: _buildStatCard(
              'Today',
              '4',
              Icons.today_rounded,
              _accent4,
            ),
          ),
        ],
      ),
    );
  }
  
  Widget _buildStatCard(String label, String value, IconData icon, Color color) {
    return AnimatedBuilder(
      animation: _cardAnimation,
      builder: (context, child) {
        return Transform.scale(
          scale: _cardAnimation.value,
          child: Container(
            padding: const EdgeInsets.all(16),
            decoration: BoxDecoration(
              gradient: LinearGradient(
                colors: [
                  color.withOpacity(0.1),
                  color.withOpacity(0.05),
                ],
                begin: Alignment.topLeft,
                end: Alignment.bottomRight,
              ),
              borderRadius: BorderRadius.circular(20),
              border: Border.all(
                color: color.withOpacity(0.3),
                width: 1,
              ),
            ),
            child: Column(
              children: [
                Icon(
                  icon,
                  color: color,
                  size: 24,
                ),
                const SizedBox(height: 8),
                Text(
                  value,
                  style: TextStyle(
                    fontSize: 20,
                    fontWeight: FontWeight.w900,
                    color: _text,
                  ),
                ),
                Text(
                  label,
                  style: TextStyle(
                    fontSize: 12,
                    color: _text2,
                    fontWeight: FontWeight.w500,
                  ),
                ),
              ],
            ),
          ),
        );
      },
    );
  }
  
  Widget _buildMainGrid() {
    return Padding(
      padding: const EdgeInsets.all(20),
      child: GridView.count(
        crossAxisCount: 2,
        crossAxisSpacing: 16,
        mainAxisSpacing: 16,
        childAspectRatio: 1.2,
        children: [
          _buildFeatureCard(
            'Time Table',
            Icons.schedule_rounded,
            _accent1,
            _accent3,
            () => _navigateToTimeTable(),
            isMain: true,
          ),
          _buildFeatureCard(
            'Students',
            Icons.groups_rounded,
            _accent2,
            _accent4,
            () => _navigateToStudents(),
            isMain: true,
          ),
          _buildFeatureCard(
            'Attendance',
            Icons.how_to_reg_rounded,
            _accent4,
            _accent1,
            () => _navigateToAttendance(),
          ),
          _buildFeatureCard(
            'Settings',
            Icons.settings_rounded,
            _accent3,
            _accent2,
            () => _navigateToSettings(),
          ),
        ],
      ),
    );
  }
  
  Widget _buildFeatureCard(
    String title,
    IconData icon,
    Color color1,
    Color color2,
    VoidCallback onTap, {
    bool isMain = false,
  }) {
    return GestureDetector(
      onTap: () {
        HapticFeedback.lightImpact();
        onTap();
      },
      child: AnimatedContainer(
        duration: const Duration(milliseconds: 300),
        decoration: BoxDecoration(
          gradient: LinearGradient(
            colors: [
              color1.withOpacity(0.1),
              color2.withOpacity(0.05),
            ],
            begin: Alignment.topLeft,
            end: Alignment.bottomRight,
          ),
          borderRadius: BorderRadius.circular(24),
          border: Border.all(
            color: color1.withOpacity(0.3),
            width: 2,
          ),
          boxShadow: [
            BoxShadow(
              color: color1.withOpacity(0.2),
              blurRadius: 20,
              spreadRadius: 0,
            ),
          ],
        ),
        child: Stack(
          children: [
            // Background pattern
            Positioned(
              right: -20,
              bottom: -20,
              child: Container(
                width: 100,
                height: 100,
                decoration: BoxDecoration(
                  gradient: RadialGradient(
                    colors: [
                      color1.withOpacity(0.2),
                      Colors.transparent,
                    ],
                  ),
                  shape: BoxShape.circle,
                ),
              ),
            ),
            
            // Content
            Padding(
              padding: const EdgeInsets.all(20),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  // Icon with glow
                  Container(
                    width: isMain ? 60 : 50,
                    height: isMain ? 60 : 50,
                    decoration: BoxDecoration(
                      gradient: LinearGradient(
                        colors: [color1, color2],
                        begin: Alignment.topLeft,
                        end: Alignment.bottomRight,
                      ),
                      borderRadius: BorderRadius.circular(20),
                      boxShadow: [
                        BoxShadow(
                          color: color1.withOpacity(0.5),
                          blurRadius: 15,
                          spreadRadius: 2,
                        ),
                      ],
                    ),
                    child: Icon(
                      icon,
                      color: Colors.white,
                      size: isMain ? 28 : 24,
                    ),
                  ),
                  
                  const Spacer(),
                  
                  // Title
                  Text(
                    title,
                    style: TextStyle(
                      fontSize: isMain ? 18 : 16,
                      fontWeight: FontWeight.w800,
                      color: _text,
                    ),
                  ),
                  
                  const SizedBox(height: 4),
                  
                  // Subtitle
                  Text(
                    isMain ? 'Manage & View' : 'Configure',
                    style: TextStyle(
                      fontSize: 12,
                      color: _text2,
                      fontWeight: FontWeight.w500,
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
  
  Widget _buildBottomNav() {
    return Container(
      margin: const EdgeInsets.all(20),
      padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 16),
      decoration: BoxDecoration(
        color: _glass,
        borderRadius: BorderRadius.circular(24),
        border: Border.all(
          color: Colors.white.withOpacity(0.1),
          width: 1,
        ),
      ),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceAround,
        children: [
          _buildNavItem(Icons.home_rounded, 'Home', true),
          _buildNavItem(Icons.schedule_rounded, 'Schedule', false),
          _buildNavItem(Icons.chat_rounded, 'Chat', false),
          _buildNavItem(Icons.person_rounded, 'Profile', false),
        ],
      ),
    );
  }
  
  Widget _buildNavItem(IconData icon, String label, bool isActive) {
    final color = isActive ? _accent1 : _text2;
    
    return GestureDetector(
      onTap: () {
        HapticFeedback.lightImpact();
        if (label == 'Schedule') {
          _navigateToTimeTable();
        } else if (label == 'Chat') {
          _navigateToChat();
        } else if (label == 'Profile') {
          _navigateToProfile();
        }
      },
      child: Column(
        mainAxisSize: MainAxisSize.min,
        children: [
          Icon(
            icon,
            color: color,
            size: 24,
          ),
          const SizedBox(height: 4),
          Text(
            label,
            style: TextStyle(
              fontSize: 11,
              color: color,
              fontWeight: isActive ? FontWeight.w700 : FontWeight.w500,
            ),
          ),
        ],
      ),
    );
  }
  
  void _navigateToTimeTable() {
    Navigator.push(
      context,
      MaterialPageRoute(
        builder: (context) => const TimeTableScreen(),
      ),
    );
  }
  
  void _navigateToStudents() {
    Navigator.push(
      context,
      MaterialPageRoute(
        builder: (context) => const StudentsScreen(),
      ),
    );
  }
  
  void _navigateToAttendance() {
    Navigator.push(
      context,
      MaterialPageRoute(
        builder: (context) => const AttendanceScreen(
          className: '10-A',
          subject: 'Mathematics',
        ),
      ),
    );
  }
  
  void _navigateToSettings() {
    Navigator.push(
      context,
      MaterialPageRoute(
        builder: (context) => const SettingsScreen(),
      ),
    );
  }
  
  void _navigateToChat() {
    Navigator.push(
      context,
      MaterialPageRoute(
        builder: (context) => const ChatScreen(),
      ),
    );
  }
  
  void _navigateToProfile() {
    Navigator.push(
      context,
      MaterialPageRoute(
        builder: (context) => const ProfileScreen(),
      ),
    );
  }
}

