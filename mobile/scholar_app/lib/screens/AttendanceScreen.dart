import 'package:flutter/material.dart';
import 'package:flutter/services.dart';

/// Attendance Screen - Exact conversion of HTML/CSS/JS design
/// Features: Modern UI with table, student cards, animations, and statistics

class AttendanceScreen extends StatefulWidget {
  final String className;
  final String subject;
  
  const AttendanceScreen({
    Key? key,
    required this.className,
    required this.subject,
  }) : super(key: key);

  @override
  State<AttendanceScreen> createState() => _AttendanceScreenState();
}

class _AttendanceScreenState extends State<AttendanceScreen>
    with TickerProviderStateMixin {
  // Color palette - matching the CSS design
  static const Color _bg = Color(0xFF0D0F14);
  static const Color _surface = Color(0xFF161922);
  static const Color _surface2 = Color(0xFF1D2130);
  static const Color _surfaceOffset = Color(0xFF232840);
  static const Color _border = Color(0x1AFFFFFF);
  static const Color _text = Color(0xFFE8EAF0);
  static const Color _textMuted = Color(0xFF8B91A8);
  static const Color _textFaint = Color(0xFF545B75);
  static const Color _primary = Color(0xFF4F83F0);
  static const Color _accent = Color(0xFFA78BFA);
  static const Color _success = Color(0xFF22C55E);
  static const Color _successBg = Color(0x3322C55E);
  static const Color _error = Color(0xFFF87171);
  static const Color _errorBg = Color(0x33F87171);
  static const Color _late = Color(0xFFFBBF24);
  static const Color _lateBg = Color(0x33FBBF24);
  
  // Sample student data - matching the HTML
  final List<Student> _students = [
    Student(
      id: 1,
      name: 'Arjun Menon',
      rollNumber: 'RL-001',
      classSection: '10-A',
      photoUrl: 'https://picsum.photos/seed/s1/120/120',
    ),
    Student(
      id: 2,
      name: 'Priya Nair',
      rollNumber: 'RL-002',
      classSection: '10-A',
      photoUrl: 'https://picsum.photos/seed/s2/120/120',
    ),
    Student(
      id: 3,
      name: 'Rahul Krishnan',
      rollNumber: 'RL-003',
      classSection: '10-A',
      photoUrl: 'https://picsum.photos/seed/s3/120/120',
    ),
    Student(
      id: 4,
      name: 'Devika Pillai',
      rollNumber: 'RL-004',
      classSection: '10-A',
      photoUrl: 'https://picsum.photos/seed/s4/120/120',
    ),
    Student(
      id: 5,
      name: 'Arun Suresh',
      rollNumber: 'RL-005',
      classSection: '10-A',
      photoUrl: 'https://picsum.photos/seed/s5/120/120',
    ),
    Student(
      id: 6,
      name: 'Meera Thomas',
      rollNumber: 'RL-006',
      classSection: '10-A',
      photoUrl: 'https://picsum.photos/seed/s6/120/120',
    ),
    Student(
      id: 7,
      name: 'Vishnu Kumar',
      rollNumber: 'RL-007',
      classSection: '10-A',
      photoUrl: 'https://picsum.photos/seed/s7/120/120',
    ),
    Student(
      id: 8,
      name: 'Anjali Das',
      rollNumber: 'RL-008',
      classSection: '10-A',
      photoUrl: 'https://picsum.photos/seed/s8/120/120',
    ),
  ];
  
  List<AttendanceRecord> _attendanceRecords = [];
  int _currentIndex = 0;
  bool _isSessionStarted = false;
  bool _isSessionComplete = false;
  bool _isAnimating = false;
  
  late AnimationController _cardAnimationController;
  late AnimationController _minimizeAnimationController;
  late Animation<double> _cardSlideAnimation;
  late Animation<double> _cardScaleAnimation;
  late Animation<double> _cardOpacityAnimation;
  
  @override
  void initState() {
    super.initState();
    _initializeAnimations();
  }
  
  void _initializeAnimations() {
    _cardAnimationController = AnimationController(
      duration: const Duration(milliseconds: 450),
      vsync: this,
    );
    
    _minimizeAnimationController = AnimationController(
      duration: const Duration(milliseconds: 380),
      vsync: this,
    );
    
    _cardSlideAnimation = Tween<double>(
      begin: 12.0,
      end: 0.0,
    ).animate(CurvedAnimation(
      parent: _cardAnimationController,
      curve: Curves.easeOutCubic,
    ));
    
    _cardScaleAnimation = Tween<double>(
      begin: 0.94,
      end: 1.0,
    ).animate(CurvedAnimation(
      parent: _cardAnimationController,
      curve: Curves.easeOutCubic,
    ));
    
    _cardOpacityAnimation = Tween<double>(
      begin: 0.0,
      end: 1.0,
    ).animate(CurvedAnimation(
      parent: _cardAnimationController,
      curve: Curves.easeOutCubic,
    ));
  }
  
  @override
  void dispose() {
    _cardAnimationController.dispose();
    _minimizeAnimationController.dispose();
    super.dispose();
  }
  
  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: _bg,
      appBar: _buildAppBar(),
      body: Column(
        children: [
          // Stats card at top
          _buildStatsCard(),
          const SizedBox(height: 16),
          
          // Main content area
          Expanded(
            child: _buildMainContent(),
          ),
        ],
      ),
    );
  }
  
  PreferredSizeWidget _buildAppBar() {
    return AppBar(
      backgroundColor: _surface,
      elevation: 0,
      title: Row(
        children: [
          Container(
            width: 36,
            height: 36,
            decoration: BoxDecoration(
              gradient: LinearGradient(
                colors: [_primary, _accent],
              ),
              borderRadius: BorderRadius.circular(8),
            ),
            child: Icon(
              Icons.people_rounded,
              color: Colors.white,
              size: 18,
            ),
          ),
          const SizedBox(width: 10),
          Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const Text(
                'AttendTrack',
                style: TextStyle(
                  fontSize: 16,
                  color: _text,
                  fontWeight: FontWeight.w800,
                ),
              ),
              Text(
                'Class Attendance System',
                style: TextStyle(
                  fontSize: 12,
                  color: _textMuted,
                ),
              ),
            ],
          ),
        ],
      ),
      leading: IconButton(
        icon: const Icon(Icons.arrow_back_ios_rounded, color: _textMuted),
        onPressed: () => Navigator.pop(context),
      ),
      actions: [
        Container(
          padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 4),
          decoration: BoxDecoration(
            color: _surface,
            border: Border.all(color: _border),
            borderRadius: BorderRadius.circular(20),
          ),
          child: Text(
            'Session: ${_attendanceRecords.length} / ${_students.length}',
            style: const TextStyle(
              fontSize: 12,
              color: _textMuted,
              fontWeight: FontWeight.w600,
            ),
          ),
        ),
        const SizedBox(width: 8),
      ],
    );
  }
  
  Widget _buildMainContent() {
    return Column(
      children: [
        // Active card (student card or complete card)
        _buildActiveCard(),
        const SizedBox(height: 16),
        
        // Table panel
        Expanded(
          child: _buildTablePanel(),
        ),
      ],
    );
  }
  
  Widget _buildTablePanel() {
    return Container(
      decoration: BoxDecoration(
        color: _surface,
        border: Border.all(color: _border),
        borderRadius: BorderRadius.circular(24),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(0.08),
            blurRadius: 3,
            offset: const Offset(0, 1),
          ),
        ],
      ),
      child: Column(
        children: [
          // Table header
          Container(
            padding: const EdgeInsets.all(18),
            decoration: BoxDecoration(
              border: Border(
                bottom: BorderSide(color: _border),
              ),
            ),
            child: Row(
              children: [
                Container(
                  width: 8,
                  height: 8,
                  decoration: const BoxDecoration(
                    color: _success,
                    shape: BoxShape.circle,
                  ),
                ),
                const SizedBox(width: 8),
                const Text(
                  'Attendance Register',
                  style: TextStyle(
                    fontSize: 16,
                    fontWeight: FontWeight.w800,
                    color: _text,
                  ),
                ),
                const Spacer(),
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 3),
                  decoration: BoxDecoration(
                    color: _surfaceOffset,
                    borderRadius: BorderRadius.circular(20),
                  ),
                  child: Text(
                    'Class ${widget.className}',
                    style: const TextStyle(
                      fontSize: 11,
                      fontWeight: FontWeight.w700,
                      color: _textMuted,
                      letterSpacing: 0.8,
                    ),
                  ),
                ),
              ],
            ),
          ),
          
          // Table content - Mobile friendly list view
          Expanded(
            child: ListView.builder(
              padding: const EdgeInsets.all(16),
              itemCount: _students.length,
              itemBuilder: (context, index) {
                final student = _students[index];
                final record = _attendanceRecords.firstWhere(
                  (r) => r.student.id == student.id,
                  orElse: () => AttendanceRecord(student: student),
                );
                
                return _buildMobileStudentCard(student, record, index);
              },
            ),
          ),
        ],
      ),
    );
  }
  
  Widget _buildMobileStudentCard(Student student, AttendanceRecord record, int index) {
    final isMarked = record.status != null;
    
    return Container(
      margin: const EdgeInsets.only(bottom: 12),
      decoration: BoxDecoration(
        color: isMarked ? _surface2 : _surfaceOffset.withOpacity(0.3),
        border: Border.all(color: _border),
        borderRadius: BorderRadius.circular(16),
      ),
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Student info row
            Row(
              children: [
                // Student avatar
                Container(
                  width: 48,
                  height: 48,
                  decoration: BoxDecoration(
                    borderRadius: BorderRadius.circular(8),
                    border: isMarked ? Border.all(color: _border) : Border.all(
                      color: _border,
                      width: 2,
                      style: BorderStyle.solid,
                    ),
                  ),
                  child: ClipRRect(
                    borderRadius: BorderRadius.circular(6),
                    child: isMarked
                        ? Image.network(
                            student.photoUrl,
                            width: 48,
                            height: 48,
                            fit: BoxFit.cover,
                            errorBuilder: (context, error, stackTrace) {
                              return Container(
                                color: _surfaceOffset,
                                child: Icon(
                                  Icons.person_rounded,
                                  color: _textFaint,
                                  size: 20,
                                ),
                              );
                            },
                          )
                        : Container(
                            color: _surfaceOffset,
                            child: Icon(
                              Icons.person_rounded,
                              color: _textFaint,
                              size: 20,
                            ),
                          ),
                  ),
                ),
                const SizedBox(width: 12),
                
                // Student details
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        student.name,
                        style: TextStyle(
                          fontSize: 16,
                          fontWeight: FontWeight.w700,
                          color: isMarked ? _text : _textFaint,
                        ),
                      ),
                      const SizedBox(height: 2),
                      Row(
                        children: [
                          Text(
                            'Roll: ${student.rollNumber}',
                            style: TextStyle(
                              fontSize: 12,
                              color: isMarked ? _textMuted : _textFaint,
                            ),
                          ),
                          const SizedBox(width: 12),
                          Text(
                            'Class: ${student.classSection}',
                            style: TextStyle(
                              fontSize: 12,
                              color: isMarked ? _textMuted : _textFaint,
                            ),
                          ),
                        ],
                      ),
                    ],
                  ),
                ),
                
                // Status badge
                if (isMarked)
                  _buildStatusBadge(record.status!)
                else
                  Container(
                    width: 40,
                    height: 40,
                    decoration: BoxDecoration(
                      borderRadius: BorderRadius.circular(8),
                      border: Border.all(
                        color: _border,
                        width: 2,
                        style: BorderStyle.solid,
                      ),
                    ),
                    child: Center(
                      child: Text(
                        '—',
                        style: TextStyle(
                          fontSize: 12,
                          color: _textFaint,
                        ),
                      ),
                    ),
                  ),
              ],
            ),
            
            // Time row (only if marked)
            if (isMarked) ...[
              const SizedBox(height: 8),
              Row(
                children: [
                  Icon(
                    Icons.access_time_rounded,
                    size: 14,
                    color: _textFaint,
                  ),
                  const SizedBox(width: 4),
                  Text(
                    'Marked at: ${record.time ?? '—'}',
                    style: const TextStyle(
                      fontSize: 12,
                      color: _textFaint,
                    ),
                  ),
                ],
              ),
            ],
          ],
        ),
      ),
    );
  }
  
  Widget _buildStatusBadge(String status) {
    Color bgColor;
    Color textColor;
    String text;
    
    switch (status) {
      case 'present':
        bgColor = _successBg;
        textColor = _success;
        text = '✓ Present';
        break;
      case 'absent':
        bgColor = _errorBg;
        textColor = _error;
        text = '✗ Absent';
        break;
      case 'late':
        bgColor = _lateBg;
        textColor = _late;
        text = '⏱ Late';
        break;
      default:
        bgColor = _surfaceOffset;
        textColor = _textFaint;
        text = '—';
    }
    
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
      decoration: BoxDecoration(
        color: bgColor,
        borderRadius: BorderRadius.circular(20),
      ),
      child: Text(
        text,
        style: TextStyle(
          fontSize: 11,
          color: textColor,
          fontWeight: FontWeight.w700,
          letterSpacing: 0.2,
        ),
      ),
    );
  }
  
  Widget _buildStatsCard() {
    final presentCount = _attendanceRecords.where((r) => r.status == 'present').length;
    final absentCount = _attendanceRecords.where((r) => r.status == 'absent').length;
    final lateCount = _attendanceRecords.where((r) => r.status == 'late').length;
    final progress = _attendanceRecords.length;
    final total = _students.length;
    final progressPercent = total > 0 ? (progress / total * 100).round() : 0;
    
    return Container(
      decoration: BoxDecoration(
        color: _surface,
        border: Border.all(color: _border),
        borderRadius: BorderRadius.circular(24),
      ),
      padding: const EdgeInsets.all(18),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text(
            'Session Stats',
            style: TextStyle(
              fontSize: 11,
              fontWeight: FontWeight.w700,
              color: _textFaint,
              letterSpacing: 0.8,
            ),
          ),
          const SizedBox(height: 14),
          
          // Stats row
          Row(
            children: [
              Expanded(
                child: _buildStatItem(
                  presentCount.toString(),
                  'Present',
                  _success,
                ),
              ),
              const SizedBox(width: 10),
              Expanded(
                child: _buildStatItem(
                  absentCount.toString(),
                  'Absent',
                  _error,
                ),
              ),
              const SizedBox(width: 10),
              Expanded(
                child: _buildStatItem(
                  lateCount.toString(),
                  'Late',
                  _late,
                ),
              ),
            ],
          ),
          
          const SizedBox(height: 14),
          
          // Progress bar
          Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  const Text(
                    'Attendance Progress',
                    style: TextStyle(
                      fontSize: 11,
                      color: _textFaint,
                    ),
                  ),
                  Text(
                    '$progressPercent%',
                    style: const TextStyle(
                      fontSize: 11,
                      color: _textFaint,
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 4),
              Container(
                height: 6,
                decoration: BoxDecoration(
                  color: _surfaceOffset,
                  borderRadius: BorderRadius.circular(3),
                ),
                child: FractionallySizedBox(
                  alignment: Alignment.centerLeft,
                  widthFactor: progressPercent / 100.0,
                  child: Container(
                    decoration: BoxDecoration(
                      gradient: LinearGradient(
                        colors: [_primary, _accent],
                      ),
                      borderRadius: BorderRadius.circular(3),
                    ),
                  ),
                ),
              ),
            ],
          ),
        ],
      ),
    );
  }
  
  Widget _buildStatItem(String value, String label, Color color) {
    return Container(
      decoration: BoxDecoration(
        color: _surface2,
        border: Border.all(color: _border),
        borderRadius: BorderRadius.circular(16),
      ),
      padding: const EdgeInsets.all(12),
      child: Column(
        children: [
          Text(
            value,
            style: TextStyle(
              fontSize: 24,
              fontWeight: FontWeight.w800,
              color: color,
            ),
          ),
          const SizedBox(height: 2),
          Text(
            label,
            style: const TextStyle(
              fontSize: 11,
              color: _textFaint,
              fontWeight: FontWeight.w500,
            ),
          ),
        ],
      ),
    );
  }
  
  Widget _buildActiveCard() {
    if (!_isSessionStarted) {
      return _buildNotStartedCard();
    }
    
    if (_isSessionComplete) {
      return _buildCompleteCard();
    }
    
    return _buildStudentCard();
  }
  
  Widget _buildNotStartedCard() {
    return Container(
      decoration: BoxDecoration(
        color: _surface,
        border: Border.all(color: _border),
        borderRadius: BorderRadius.circular(24),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(0.2),
            blurRadius: 32,
            offset: const Offset(0, 8),
          ),
        ],
      ),
      padding: const EdgeInsets.all(32),
      child: Column(
        children: [
          const Text(
            '📋',
            style: TextStyle(fontSize: 40),
          ),
          const SizedBox(height: 14),
          const Text(
            'Ready to Take Attendance',
            style: TextStyle(
              fontSize: 16,
              fontWeight: FontWeight.w800,
              color: _textMuted,
            ),
          ),
          const SizedBox(height: 4),
          const Text(
            'Click below to begin the attendance session',
            style: TextStyle(
              fontSize: 13,
              color: _textFaint,
            ),
            textAlign: TextAlign.center,
          ),
          const SizedBox(height: 16),
          ElevatedButton(
            onPressed: _startAttendance,
            style: ElevatedButton.styleFrom(
              backgroundColor: _primary,
              foregroundColor: Colors.white,
              elevation: 0,
              padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 12),
              shape: RoundedRectangleBorder(
                borderRadius: BorderRadius.circular(16),
              ),
              shadowColor: Colors.black.withOpacity(0.3),
            ),
            child: const Row(
              mainAxisSize: MainAxisSize.min,
              children: [
                Icon(Icons.play_arrow_rounded, size: 16),
                SizedBox(width: 8),
                Text(
                  'Start Session',
                  style: TextStyle(
                    fontSize: 14,
                    fontWeight: FontWeight.w700,
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
  
  Widget _buildStudentCard() {
    if (_currentIndex >= _students.length) return const SizedBox.shrink();
    
    final student = _students[_currentIndex];
    
    return AnimatedBuilder(
      animation: _cardAnimationController,
      builder: (context, child) {
        return Transform.translate(
          offset: Offset(0, _cardSlideAnimation.value),
          child: Transform.scale(
            scale: _cardScaleAnimation.value,
            child: Opacity(
              opacity: _cardOpacityAnimation.value,
              child: Container(
                decoration: BoxDecoration(
                  color: _surface,
                  border: Border.all(color: _border),
                  borderRadius: BorderRadius.circular(24),
                  boxShadow: [
                    BoxShadow(
                      color: Colors.black.withOpacity(0.2),
                      blurRadius: 32,
                      offset: const Offset(0, 8),
                    ),
                  ],
                ),
                child: Column(
                  children: [
                    // Card top bar
                    Container(
                      padding: const EdgeInsets.all(16),
                      child: Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          const Text(
                            'Mark Attendance',
                            style: TextStyle(
                              fontSize: 11,
                              fontWeight: FontWeight.w700,
                              color: _textFaint,
                              letterSpacing: 0.8,
                            ),
                          ),
                          Container(
                            padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 3),
                            decoration: BoxDecoration(
                              gradient: LinearGradient(
                                colors: [_primary, _accent],
                              ),
                              borderRadius: BorderRadius.circular(20),
                            ),
                            child: Text(
                              '${_currentIndex + 1} of ${_students.length}',
                              style: const TextStyle(
                                fontSize: 11,
                                fontWeight: FontWeight.w700,
                                color: Colors.white,
                              ),
                            ),
                          ),
                        ],
                      ),
                    ),
                    
                    // Photo section
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 20),
                      child: Column(
                        children: [
                          // Student photo with ring
                          Container(
                            width: 120,
                            height: 120,
                            decoration: BoxDecoration(
                              borderRadius: BorderRadius.circular(16),
                              border: Border.all(color: _border, width: 3),
                              boxShadow: [
                                BoxShadow(
                                  color: Colors.black.withOpacity(0.1),
                                  blurRadius: 16,
                                  offset: const Offset(0, 4),
                                ),
                              ],
                            ),
                            child: ClipRRect(
                              borderRadius: BorderRadius.circular(13),
                              child: Image.network(
                                student.photoUrl,
                                width: 120,
                                height: 120,
                                fit: BoxFit.cover,
                                errorBuilder: (context, error, stackTrace) {
                                  return Container(
                                    color: _surfaceOffset,
                                    child: Icon(
                                      Icons.person_rounded,
                                      color: _textFaint,
                                      size: 40,
                                    ),
                                  );
                                },
                              ),
                            ),
                          ),
                          const SizedBox(height: 14),
                          
                          // Student info
                          Text(
                            student.name,
                            style: const TextStyle(
                              fontSize: 19,
                              fontWeight: FontWeight.w800,
                              color: _text,
                            ),
                          ),
                          const SizedBox(height: 4),
                          Row(
                            mainAxisAlignment: MainAxisAlignment.center,
                            children: [
                              _buildInfoChip(Icons.grid_view_rounded, student.rollNumber),
                              const SizedBox(width: 8),
                              _buildInfoChip(Icons.home_rounded, student.classSection),
                            ],
                          ),
                        ],
                      ),
                    ),
                    
                    const SizedBox(height: 16),
                    
                    // Divider
                    Container(
                      height: 1,
                      color: _border,
                      margin: const EdgeInsets.symmetric(horizontal: 20),
                    ),
                    
                    const SizedBox(height: 12),
                    
                    // Action buttons
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 20),
                      child: Column(
                        children: [
                          Row(
                            children: [
                              Expanded(
                                child: _buildActionButton(
                                  'Present',
                                  Icons.check_rounded,
                                  _success,
                                  () => _markAttendance('present'),
                                ),
                              ),
                              const SizedBox(width: 10),
                              Expanded(
                                child: _buildActionButton(
                                  'Absent',
                                  Icons.close_rounded,
                                  _error,
                                  () => _markAttendance('absent'),
                                ),
                              ),
                            ],
                          ),
                          const SizedBox(height: 10),
                          _buildActionButton(
                            'Late',
                            Icons.access_time_rounded,
                            _late,
                            () => _markAttendance('late'),
                          ),
                        ],
                      ),
                    ),
                    
                    const SizedBox(height: 20),
                  ],
                ),
              ),
            ),
          ),
        );
      },
    );
  }
  
  Widget _buildInfoChip(IconData icon, String text) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 3),
      decoration: BoxDecoration(
        color: _surface2,
        border: Border.all(color: _border),
        borderRadius: BorderRadius.circular(20),
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Icon(icon, size: 10, color: _textMuted),
          const SizedBox(width: 4),
          Text(
            text,
            style: const TextStyle(
              fontSize: 11,
              fontWeight: FontWeight.w600,
              color: _textMuted,
            ),
          ),
        ],
      ),
    );
  }
  
  Widget _buildActionButton(
    String label,
    IconData icon,
    Color color,
    VoidCallback onPressed,
  ) {
    return ElevatedButton(
      onPressed: _isAnimating ? null : onPressed,
      style: ElevatedButton.styleFrom(
        backgroundColor: color,
        foregroundColor: Colors.white,
        elevation: 0,
        padding: const EdgeInsets.symmetric(vertical: 11),
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(16),
        ),
        shadowColor: color.withOpacity(0.3),
      ),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Icon(icon, size: 15),
          const SizedBox(width: 6),
          Text(
            label,
            style: const TextStyle(
              fontSize: 14,
              fontWeight: FontWeight.w700,
            ),
          ),
        ],
      ),
    );
  }
  
  Widget _buildCompleteCard() {
    final presentCount = _attendanceRecords.where((r) => r.status == 'present').length;
    final absentCount = _attendanceRecords.where((r) => r.status == 'absent').length;
    final lateCount = _attendanceRecords.where((r) => r.status == 'late').length;
    
    return Container(
      decoration: BoxDecoration(
        color: _surface,
        border: Border.all(color: _border),
        borderRadius: BorderRadius.circular(24),
      ),
      padding: const EdgeInsets.all(32),
      child: Column(
        children: [
          Container(
            width: 64,
            height: 64,
            decoration: BoxDecoration(
              color: _successBg,
              borderRadius: BorderRadius.circular(32),
            ),
            child: Icon(
              Icons.check_rounded,
              color: _success,
              size: 28,
            ),
          ),
          const SizedBox(height: 16),
          const Text(
            'Session Complete! 🎉',
            style: TextStyle(
              fontSize: 20,
              fontWeight: FontWeight.w800,
              color: _text,
            ),
          ),
          const SizedBox(height: 4),
          Text(
            '$presentCount present · $absentCount absent · $lateCount late — out of ${_students.length} students.',
            style: const TextStyle(
              fontSize: 14,
              color: _textMuted,
            ),
            textAlign: TextAlign.center,
          ),
          const SizedBox(height: 16),
          ElevatedButton(
            onPressed: _resetSession,
            style: ElevatedButton.styleFrom(
              backgroundColor: _primary,
              foregroundColor: Colors.white,
              elevation: 0,
              padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 10),
              shape: RoundedRectangleBorder(
                borderRadius: BorderRadius.circular(16),
              ),
              shadowColor: Colors.black.withOpacity(0.3),
            ),
            child: const Row(
              mainAxisSize: MainAxisSize.min,
              children: [
                Icon(Icons.refresh_rounded, size: 14),
                SizedBox(width: 8),
                Text(
                  'New Session',
                  style: TextStyle(
                    fontSize: 14,
                    fontWeight: FontWeight.w700,
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
  
  void _startAttendance() {
    setState(() {
      _isSessionStarted = true;
      _currentIndex = 0;
      _attendanceRecords.clear();
    });
    
    _cardAnimationController.forward();
  }
  
  void _markAttendance(String status) {
    if (_isAnimating || _currentIndex >= _students.length) return;
    
    setState(() {
      _isAnimating = true;
    });
    
    final student = _students[_currentIndex];
    final now = DateTime.now();
    final timeStr = '${now.hour.toString().padLeft(2, '0')}:${now.minute.toString().padLeft(2, '0')}';
    
    final record = AttendanceRecord(
      student: student,
      status: status,
      time: timeStr,
    );
    
    setState(() {
      _attendanceRecords.add(record);
    });
    
    // Minimize animation
    _minimizeAnimationController.forward().then((_) {
      _minimizeAnimationController.reset();
      
      setState(() {
        _currentIndex++;
        _isAnimating = false;
      });
      
      if (_currentIndex < _students.length) {
        _cardAnimationController.reset();
        _cardAnimationController.forward();
      } else {
        setState(() {
          _isSessionComplete = true;
        });
      }
    });
    
    HapticFeedback.lightImpact();
  }
  
  void _resetSession() {
    setState(() {
      _isSessionStarted = false;
      _isSessionComplete = false;
      _currentIndex = 0;
      _attendanceRecords.clear();
      _isAnimating = false;
    });
    
    _cardAnimationController.reset();
    _minimizeAnimationController.reset();
  }
}

// Models
class Student {
  final int id;
  final String name;
  final String rollNumber;
  final String classSection;
  final String photoUrl;
  
  Student({
    required this.id,
    required this.name,
    required this.rollNumber,
    required this.classSection,
    required this.photoUrl,
  });
}

class AttendanceRecord {
  final Student student;
  final String? status;
  final String? time;
  
  AttendanceRecord({
    required this.student,
    this.status,
    this.time,
  });
}
