import 'package:flutter/material.dart';
import 'package:flutter/services.dart';

/// Settings Screen - God Mode UI with Premium Settings
/// Features: Glass morphism, toggle switches, profile settings

class SettingsScreen extends StatefulWidget {
  const SettingsScreen({Key? key}) : super(key: key);

  @override
  State<SettingsScreen> createState() => _SettingsScreenState();
}

class _SettingsScreenState extends State<SettingsScreen>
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
  
  late AnimationController _switchController;
  late AnimationController _cardController;
  
  bool _notificationsEnabled = true;
  bool _darkModeEnabled = true;
  bool _biometricEnabled = false;
  bool _autoBackupEnabled = true;
  bool _soundEnabled = true;
  bool _vibrationEnabled = true;
  
  @override
  void initState() {
    super.initState();
    _initializeAnimations();
  }
  
  void _initializeAnimations() {
    _switchController = AnimationController(
      duration: const Duration(milliseconds: 300),
      vsync: this,
    );
    
    _cardController = AnimationController(
      duration: const Duration(milliseconds: 600),
      vsync: this,
    );
    
    _cardController.forward();
  }
  
  @override
  void dispose() {
    _switchController.dispose();
    _cardController.dispose();
    super.dispose();
  }
  
  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: _bg,
      body: Stack(
        children: [
          // Animated background
          _buildAnimatedBackground(),
          
          // Main content
          SafeArea(
            child: Column(
              children: [
                // Header
                _buildHeader(),
                
                // Profile section
                _buildProfileSection(),
                
                // Settings list
                Expanded(
                  child: _buildSettingsList(),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
  
  Widget _buildAnimatedBackground() {
    return Container(
      decoration: BoxDecoration(
        gradient: LinearGradient(
          begin: Alignment.topLeft,
          end: Alignment.bottomRight,
          colors: [
            _accent3.withOpacity(0.05),
            _accent1.withOpacity(0.03),
            _bg,
          ],
        ),
      ),
    );
  }
  
  Widget _buildHeader() {
    return Container(
      padding: const EdgeInsets.all(20),
      child: Row(
        children: [
          // Back button
          GestureDetector(
            onTap: () => Navigator.pop(context),
            child: Container(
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
              child: Center(
                child: Icon(
                  Icons.arrow_back_ios_rounded,
                  color: _accent3,
                  size: 20,
                ),
              ),
            ),
          ),
          
          const SizedBox(width: 16),
          
          // Title
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text(
                  'SETTINGS',
                  style: TextStyle(
                    fontSize: 24,
                    fontWeight: FontWeight.w900,
                    color: _text,
                    letterSpacing: 2,
                  ),
                ),
                Text(
                  'Customize your experience',
                  style: TextStyle(
                    fontSize: 14,
                    color: _text2,
                    fontWeight: FontWeight.w500,
                  ),
                ),
              ],
            ),
          ),
          
          // Save button
          Container(
            width: 45,
            height: 45,
            decoration: BoxDecoration(
              gradient: LinearGradient(
                colors: [_accent3, _accent1],
              ),
              borderRadius: BorderRadius.circular(16),
              boxShadow: [
                BoxShadow(
                  color: _accent3.withOpacity(0.5),
                  blurRadius: 15,
                  spreadRadius: 2,
                ),
              ],
            ),
            child: const Center(
              child: Icon(
                Icons.save_rounded,
                color: Colors.white,
                size: 24,
              ),
            ),
          ),
        ],
      ),
    );
  }
  
  Widget _buildProfileSection() {
    return Container(
      margin: const EdgeInsets.all(20),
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
          // Profile picture
          Container(
            width: 80,
            height: 80,
            decoration: BoxDecoration(
              gradient: LinearGradient(
                colors: [_accent3, _accent1],
                begin: Alignment.topLeft,
                end: Alignment.bottomRight,
              ),
              borderRadius: BorderRadius.circular(24),
              boxShadow: [
                BoxShadow(
                  color: _accent3.withOpacity(0.5),
                  blurRadius: 20,
                  spreadRadius: 2,
                ),
              ],
            ),
            child: Container(
              decoration: BoxDecoration(
                shape: BoxShape.circle,
                border: Border.all(
                  color: _bg,
                  width: 3,
                ),
              ),
              child: const Icon(
                Icons.person_rounded,
                color: Colors.white,
                size: 32,
              ),
            ),
          ),
          
          const SizedBox(width: 20),
          
          // Profile info
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text(
                  'Mr. Anderson',
                  style: TextStyle(
                    fontSize: 20,
                    fontWeight: FontWeight.w900,
                    color: _text,
                  ),
                ),
                const SizedBox(height: 4),
                Text(
                  'anderson@school.edu',
                  style: TextStyle(
                    fontSize: 14,
                    color: _text2,
                    fontWeight: FontWeight.w500,
                  ),
                ),
                const SizedBox(height: 8),
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                  decoration: BoxDecoration(
                    gradient: LinearGradient(
                      colors: [_accent3.withOpacity(0.2), _accent1.withOpacity(0.1)],
                    ),
                    borderRadius: BorderRadius.circular(12),
                    border: Border.all(
                      color: _accent3.withOpacity(0.3),
                      width: 1,
                    ),
                  ),
                  child: Text(
                    'Premium Teacher',
                    style: TextStyle(
                      fontSize: 12,
                      fontWeight: FontWeight.w700,
                      color: _accent3,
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
  
  Widget _buildSettingsList() {
    return ListView(
      padding: const EdgeInsets.symmetric(horizontal: 20),
      children: [
        // General Settings
        _buildSettingsSection(
          'General',
          [
            _buildSettingTile(
              'Dark Mode',
              'Enable dark theme',
              Icons.dark_mode_rounded,
              _darkModeEnabled,
              _accent1,
              (value) => setState(() => _darkModeEnabled = value),
            ),
            _buildSettingTile(
              'Notifications',
              'Push notifications',
              Icons.notifications_rounded,
              _notificationsEnabled,
              _accent2,
              (value) => setState(() => _notificationsEnabled = value),
            ),
            _buildSettingTile(
              'Sound Effects',
              'App sound effects',
              Icons.volume_up_rounded,
              _soundEnabled,
              _accent4,
              (value) => setState(() => _soundEnabled = value),
            ),
            _buildSettingTile(
              'Vibration',
              'Haptic feedback',
              Icons.vibration_rounded,
              _vibrationEnabled,
              Colors.orange,
              (value) => setState(() => _vibrationEnabled = value),
            ),
          ],
        ),
        
        const SizedBox(height: 24),
        
        // Security Settings
        _buildSettingsSection(
          'Security',
          [
            _buildSettingTile(
              'Biometric Login',
              'Fingerprint/Face ID',
              Icons.fingerprint_rounded,
              _biometricEnabled,
              _accent3,
              (value) => setState(() => _biometricEnabled = value),
            ),
            _buildSettingTile(
              'Auto Backup',
              'Cloud backup enabled',
              Icons.cloud_upload_rounded,
              _autoBackupEnabled,
              _accent1,
              (value) => setState(() => _autoBackupEnabled = value),
            ),
          ],
        ),
        
        const SizedBox(height: 24),
        
        // Other Settings
        _buildSettingsSection(
          'Other',
          [
            _buildActionTile(
              'Privacy Policy',
              'View privacy policy',
              Icons.privacy_tip_rounded,
              _accent2,
              () => _showPrivacyPolicy(),
            ),
            _buildActionTile(
              'Terms of Service',
              'View terms and conditions',
              Icons.description_rounded,
              _accent3,
              () => _showTermsOfService(),
            ),
            _buildActionTile(
              'About',
              'App version and info',
              Icons.info_rounded,
              _accent4,
              () => _showAbout(),
            ),
          ],
        ),
        
        const SizedBox(height: 20),
      ],
    );
  }
  
  Widget _buildSettingsSection(String title, List<Widget> children) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          title,
          style: const TextStyle(
            fontSize: 16,
            fontWeight: FontWeight.w800,
            color: _text,
            letterSpacing: 1,
          ),
        ),
        const SizedBox(height: 16),
        ...children,
      ],
    );
  }
  
  Widget _buildSettingTile(
    String title,
    String subtitle,
    IconData icon,
    bool value,
    Color accentColor,
    Function(bool) onChanged,
  ) {
    return AnimatedBuilder(
      animation: _cardController,
      builder: (context, child) {
        return Transform.translate(
          offset: Offset(0, 30 * (1 - _cardController.value)),
          child: Opacity(
            opacity: _cardController.value,
            child: Container(
              margin: const EdgeInsets.only(bottom: 12),
              padding: const EdgeInsets.all(16),
              decoration: BoxDecoration(
                gradient: LinearGradient(
                  colors: [
                    accentColor.withOpacity(0.05),
                    Colors.transparent,
                  ],
                  begin: Alignment.topLeft,
                  end: Alignment.bottomRight,
                ),
                borderRadius: BorderRadius.circular(16),
                border: Border.all(
                  color: Colors.white.withOpacity(0.1),
                  width: 1,
                ),
              ),
              child: Row(
                children: [
                  // Icon
                  Container(
                    width: 40,
                    height: 40,
                    decoration: BoxDecoration(
                      gradient: LinearGradient(
                        colors: [accentColor, accentColor.withOpacity(0.7)],
                        begin: Alignment.topLeft,
                        end: Alignment.bottomRight,
                      ),
                      borderRadius: BorderRadius.circular(12),
                    ),
                    child: Icon(
                      icon,
                      color: Colors.white,
                      size: 20,
                    ),
                  ),
                  
                  const SizedBox(width: 16),
                  
                  // Text
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          title,
                          style: const TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w700,
                            color: _text,
                          ),
                        ),
                        Text(
                          subtitle,
                          style: const TextStyle(
                            fontSize: 12,
                            color: _text2,
                            fontWeight: FontWeight.w500,
                          ),
                        ),
                      ],
                    ),
                  ),
                  
                  // Custom switch
                  GestureDetector(
                    onTap: () {
                      HapticFeedback.lightImpact();
                      onChanged(!value);
                    },
                    child: AnimatedContainer(
                      duration: const Duration(milliseconds: 300),
                      width: 50,
                      height: 28,
                      decoration: BoxDecoration(
                        gradient: value
                            ? LinearGradient(
                                colors: [accentColor, accentColor.withOpacity(0.7)],
                              )
                            : null,
                        color: value ? null : _glass,
                        borderRadius: BorderRadius.circular(14),
                        border: Border.all(
                          color: value ? Colors.transparent : Colors.white.withOpacity(0.1),
                          width: 1,
                        ),
                      ),
                      child: AnimatedAlign(
                        duration: const Duration(milliseconds: 300),
                        alignment: value ? Alignment.centerRight : Alignment.centerLeft,
                        child: Container(
                          width: 24,
                          height: 24,
                          decoration: BoxDecoration(
                            color: Colors.white,
                            borderRadius: BorderRadius.circular(12),
                            boxShadow: [
                              BoxShadow(
                                color: Colors.black.withOpacity(0.2),
                                blurRadius: 4,
                                offset: const Offset(0, 2),
                              ),
                            ],
                          ),
                        ),
                      ),
                    ),
                  ),
                ],
              ),
            ),
          ),
        );
      },
    );
  }
  
  Widget _buildActionTile(
    String title,
    String subtitle,
    IconData icon,
    Color accentColor,
    VoidCallback onTap,
  ) {
    return GestureDetector(
      onTap: () {
        HapticFeedback.lightImpact();
        onTap();
      },
      child: Container(
        margin: const EdgeInsets.only(bottom: 12),
        padding: const EdgeInsets.all(16),
        decoration: BoxDecoration(
          gradient: LinearGradient(
            colors: [
              accentColor.withOpacity(0.05),
              Colors.transparent,
            ],
            begin: Alignment.topLeft,
            end: Alignment.bottomRight,
          ),
          borderRadius: BorderRadius.circular(16),
          border: Border.all(
            color: Colors.white.withOpacity(0.1),
            width: 1,
          ),
        ),
        child: Row(
          children: [
            // Icon
            Container(
              width: 40,
              height: 40,
              decoration: BoxDecoration(
                gradient: LinearGradient(
                  colors: [accentColor, accentColor.withOpacity(0.7)],
                  begin: Alignment.topLeft,
                  end: Alignment.bottomRight,
                ),
                borderRadius: BorderRadius.circular(12),
              ),
              child: Icon(
                icon,
                color: Colors.white,
                size: 20,
              ),
            ),
            
            const SizedBox(width: 16),
            
            // Text
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    title,
                    style: const TextStyle(
                      fontSize: 16,
                      fontWeight: FontWeight.w700,
                      color: _text,
                    ),
                  ),
                  Text(
                    subtitle,
                    style: const TextStyle(
                      fontSize: 12,
                      color: _text2,
                      fontWeight: FontWeight.w500,
                    ),
                  ),
                ],
              ),
            ),
            
            // Arrow
            Icon(
              Icons.arrow_forward_ios_rounded,
              color: _text2,
              size: 16,
            ),
          ],
        ),
      ),
    );
  }
  
  void _showPrivacyPolicy() {
    showDialog(
      context: context,
      builder: (context) => _buildDialog(
        'Privacy Policy',
        'Your privacy is important to us. We collect minimal data necessary to provide the best educational experience...',
      ),
    );
  }
  
  void _showTermsOfService() {
    showDialog(
      context: context,
      builder: (context) => _buildDialog(
        'Terms of Service',
        'By using this app, you agree to our terms of service. These terms govern your use of our educational platform...',
      ),
    );
  }
  
  void _showAbout() {
    showDialog(
      context: context,
      builder: (context) => _buildDialog(
        'About',
        'Scholar App v1.0.0\n\nA premium educational management system designed for modern schools.\n\n© 2024 Scholar Inc.',
      ),
    );
  }
  
  Widget _buildDialog(String title, String content) {
    return Dialog(
      backgroundColor: _surface,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(20),
      ),
      child: Container(
        padding: const EdgeInsets.all(24),
        decoration: BoxDecoration(
          borderRadius: BorderRadius.circular(20),
        ),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              title,
              style: const TextStyle(
                fontSize: 20,
                fontWeight: FontWeight.w900,
                color: _text,
              ),
            ),
            const SizedBox(height: 16),
            Text(
              content,
              style: const TextStyle(
                fontSize: 14,
                color: _text2,
                height: 1.5,
              ),
            ),
            const SizedBox(height: 20),
            Align(
              alignment: Alignment.center,
              child: GestureDetector(
                onTap: () => Navigator.pop(context),
                child: Container(
                  padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 12),
                  decoration: BoxDecoration(
                    gradient: LinearGradient(
                      colors: [_accent3, _accent1],
                    ),
                    borderRadius: BorderRadius.circular(12),
                  ),
                  child: const Text(
                    'Got it',
                    style: TextStyle(
                      fontSize: 14,
                      fontWeight: FontWeight.w700,
                      color: Colors.white,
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
}
