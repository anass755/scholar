import 'package:flutter/material.dart';
import 'package:flutter/services.dart';

/// Time Table Screen - God Mode UI with Weekly Schedule
/// Features: Glass morphism, animated cards, premium design

class TimeTableScreen extends StatefulWidget {
  const TimeTableScreen({Key? key}) : super(key: key);

  @override
  State<TimeTableScreen> createState() => _TimeTableScreenState();
}

class _TimeTableScreenState extends State<TimeTableScreen>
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
  
  late AnimationController _tabController;
  late AnimationController _cardController;
  int _selectedDay = 0;
  
  final List<String> _days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
  final List<Map<String, dynamic>> _schedule = [
    {
      'time': '8:00 - 9:00',
      'subject': 'Mathematics',
      'class': '10-A',
      'teacher': 'Mr. Anderson',
      'color': _accent1,
      'icon': Icons.calculate_rounded,
    },
    {
      'time': '9:30 - 10:30',
      'subject': 'Physics',
      'class': '10-B',
      'teacher': 'Dr. Smith',
      'color': _accent2,
      'icon': Icons.science_rounded,
    },
    {
      'time': '11:00 - 12:00',
      'subject': 'Chemistry',
      'class': '10-A',
      'teacher': 'Ms. Johnson',
      'color': _accent3,
      'icon': Icons.biotech_rounded,
    },
    {
      'time': '1:00 - 2:00',
      'subject': 'English',
      'class': '10-C',
      'teacher': 'Mrs. Davis',
      'color': _accent4,
      'icon': Icons.menu_book_rounded,
    },
    {
      'time': '2:30 - 3:30',
      'subject': 'Computer Science',
      'class': '10-A',
      'teacher': 'Mr. Wilson',
      'color': _accent1,
      'icon': Icons.computer_rounded,
    },
  ];
  
  @override
  void initState() {
    super.initState();
    _initializeAnimations();
  }
  
  void _initializeAnimations() {
    _tabController = AnimationController(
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
    _tabController.dispose();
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
                
                // Day selector
                _buildDaySelector(),
                
                // Schedule list
                Expanded(
                  child: _buildScheduleList(),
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
            _accent1.withOpacity(0.05),
            _accent3.withOpacity(0.03),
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
                  color: _accent1,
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
                  'TIME TABLE',
                  style: TextStyle(
                    fontSize: 24,
                    fontWeight: FontWeight.w900,
                    color: _text,
                    letterSpacing: 2,
                  ),
                ),
                Text(
                  'Weekly Schedule',
                  style: TextStyle(
                    fontSize: 14,
                    color: _text2,
                    fontWeight: FontWeight.w500,
                  ),
                ),
              ],
            ),
          ),
          
          // Add button
          Container(
            width: 45,
            height: 45,
            decoration: BoxDecoration(
              gradient: LinearGradient(
                colors: [_accent1, _accent3],
              ),
              borderRadius: BorderRadius.circular(16),
              boxShadow: [
                BoxShadow(
                  color: _accent1.withOpacity(0.5),
                  blurRadius: 15,
                  spreadRadius: 2,
                ),
              ],
            ),
            child: const Center(
              child: Icon(
                Icons.add_rounded,
                color: Colors.white,
                size: 24,
              ),
            ),
          ),
        ],
      ),
    );
  }
  
  Widget _buildDaySelector() {
    return Container(
      margin: const EdgeInsets.symmetric(horizontal: 20),
      padding: const EdgeInsets.all(8),
      decoration: BoxDecoration(
        color: _glass,
        borderRadius: BorderRadius.circular(20),
        border: Border.all(
          color: Colors.white.withOpacity(0.1),
          width: 1,
        ),
      ),
      child: Row(
        children: List.generate(_days.length, (index) {
          final isSelected = index == _selectedDay;
          
          return Expanded(
            child: GestureDetector(
              onTap: () {
                HapticFeedback.lightImpact();
                setState(() {
                  _selectedDay = index;
                });
                _tabController.forward();
              },
              child: AnimatedContainer(
                duration: const Duration(milliseconds: 300),
                margin: const EdgeInsets.symmetric(horizontal: 4),
                padding: const EdgeInsets.symmetric(vertical: 12),
                decoration: BoxDecoration(
                  gradient: isSelected
                      ? LinearGradient(
                          colors: [_accent1, _accent3],
                        )
                      : null,
                  color: isSelected ? null : Colors.transparent,
                  borderRadius: BorderRadius.circular(16),
                ),
                child: Text(
                  _days[index],
                  textAlign: TextAlign.center,
                  style: TextStyle(
                    fontSize: 14,
                    fontWeight: FontWeight.w700,
                    color: isSelected ? Colors.white : _text2,
                  ),
                ),
              ),
            ),
          );
        }),
      ),
    );
  }
  
  Widget _buildScheduleList() {
    return ListView.builder(
      padding: const EdgeInsets.all(20),
      itemCount: _schedule.length,
      itemBuilder: (context, index) {
        return AnimatedBuilder(
          animation: _cardController,
          builder: (context, child) {
            final delay = index * 0.1;
            final animationValue = (_cardController.value - delay).clamp(0.0, 1.0);
            
            return Transform.translate(
              offset: Offset(0, 50 * (1 - animationValue)),
              child: Opacity(
                opacity: animationValue,
                child: _buildScheduleCard(_schedule[index], index),
              ),
            );
          },
        );
      },
    );
  }
  
  Widget _buildScheduleCard(Map<String, dynamic> schedule, int index) {
    return Container(
      margin: const EdgeInsets.only(bottom: 16),
      decoration: BoxDecoration(
        gradient: LinearGradient(
          colors: [
            (schedule['color'] as Color).withOpacity(0.1),
            (schedule['color'] as Color).withOpacity(0.05),
          ],
          begin: Alignment.topLeft,
          end: Alignment.bottomRight,
        ),
        borderRadius: BorderRadius.circular(20),
        border: Border.all(
          color: (schedule['color'] as Color).withOpacity(0.3),
          width: 2,
        ),
      ),
      child: Padding(
        padding: const EdgeInsets.all(20),
        child: Row(
          children: [
            // Time column
            Container(
              width: 80,
              height: 80,
              decoration: BoxDecoration(
                gradient: LinearGradient(
                  colors: [
                    schedule['color'] as Color,
                    (schedule['color'] as Color).withOpacity(0.7),
                  ],
                  begin: Alignment.topLeft,
                  end: Alignment.bottomRight,
                ),
                borderRadius: BorderRadius.circular(16),
                boxShadow: [
                  BoxShadow(
                    color: (schedule['color'] as Color).withOpacity(0.3),
                    blurRadius: 15,
                    spreadRadius: 2,
                  ),
                ],
              ),
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  Text(
                    schedule['time'].toString().split(' - ')[0],
                    style: const TextStyle(
                      fontSize: 14,
                      fontWeight: FontWeight.w700,
                      color: Colors.white,
                    ),
                  ),
                  Text(
                    '↓',
                    style: TextStyle(
                      fontSize: 12,
                      color: Colors.white.withOpacity(0.7),
                    ),
                  ),
                  Text(
                    schedule['time'].toString().split(' - ')[1],
                    style: const TextStyle(
                      fontSize: 14,
                      fontWeight: FontWeight.w700,
                      color: Colors.white,
                    ),
                  ),
                ],
              ),
            ),
            
            const SizedBox(width: 16),
            
            // Content
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    children: [
                      Icon(
                        schedule['icon'] as IconData,
                        color: schedule['color'] as Color,
                        size: 20,
                      ),
                      const SizedBox(width: 8),
                      Expanded(
                        child: Text(
                          schedule['subject'] as String,
                          style: const TextStyle(
                            fontSize: 18,
                            fontWeight: FontWeight.w800,
                            color: _text,
                          ),
                        ),
                      ),
                    ],
                  ),
                  
                  const SizedBox(height: 8),
                  
                  Row(
                    children: [
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 4),
                        decoration: BoxDecoration(
                          color: (schedule['color'] as Color).withOpacity(0.2),
                          borderRadius: BorderRadius.circular(12),
                        ),
                        child: Text(
                          schedule['class'] as String,
                          style: TextStyle(
                            fontSize: 12,
                            fontWeight: FontWeight.w600,
                            color: schedule['color'] as Color,
                          ),
                        ),
                      ),
                      const SizedBox(width: 8),
                      Text(
                        '• ${schedule['teacher']}',
                        style: const TextStyle(
                          fontSize: 12,
                          color: _text2,
                          fontWeight: FontWeight.w500,
                        ),
                      ),
                    ],
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }
}
