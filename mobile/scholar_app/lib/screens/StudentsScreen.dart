import 'package:flutter/material.dart';
import 'package:flutter/services.dart';

/// Students Screen - God Mode UI with Student Management
/// Features: Glass morphism, search, filters, student cards

class StudentsScreen extends StatefulWidget {
  const StudentsScreen({Key? key}) : super(key: key);

  @override
  State<StudentsScreen> createState() => _StudentsScreenState();
}

class _StudentsScreenState extends State<StudentsScreen>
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
  
  late AnimationController _searchController;
  late AnimationController _cardController;
  late TextEditingController _searchTextController;
  String _selectedFilter = 'All';
  final List<String> _filters = ['All', 'Present', 'Absent', 'Late'];
  
  final List<Map<String, dynamic>> _students = [
    {
      'name': 'Arjun Menon',
      'roll': 'RL-001',
      'class': '10-A',
      'email': 'arjun@school.edu',
      'phone': '+91 98765 43210',
      'attendance': 'Present',
      'photo': 'https://picsum.photos/seed/arjun/100/100',
      'color': _accent1,
    },
    {
      'name': 'Priya Nair',
      'roll': 'RL-002',
      'class': '10-A',
      'email': 'priya@school.edu',
      'phone': '+91 98765 43211',
      'attendance': 'Present',
      'photo': 'https://picsum.photos/seed/priya/100/100',
      'color': _accent2,
    },
    {
      'name': 'Rahul Krishnan',
      'roll': 'RL-003',
      'class': '10-B',
      'email': 'rahul@school.edu',
      'phone': '+91 98765 43212',
      'attendance': 'Absent',
      'photo': 'https://picsum.photos/seed/rahul/100/100',
      'color': _accent3,
    },
    {
      'name': 'Devika Pillai',
      'roll': 'RL-004',
      'class': '10-A',
      'email': 'devika@school.edu',
      'phone': '+91 98765 43213',
      'attendance': 'Late',
      'photo': 'https://picsum.photos/seed/devika/100/100',
      'color': _accent4,
    },
    {
      'name': 'Arun Suresh',
      'roll': 'RL-005',
      'class': '10-C',
      'email': 'arun@school.edu',
      'phone': '+91 98765 43214',
      'attendance': 'Present',
      'photo': 'https://picsum.photos/seed/arun/100/100',
      'color': _accent1,
    },
    {
      'name': 'Meera Thomas',
      'roll': 'RL-006',
      'class': '10-B',
      'email': 'meera@school.edu',
      'phone': '+91 98765 43215',
      'attendance': 'Present',
      'photo': 'https://picsum.photos/seed/meera/100/100',
      'color': _accent2,
    },
  ];
  
  List<Map<String, dynamic>> get _filteredStudents {
    var filtered = _students;
    
    // Apply search filter
    if (_searchTextController.text.isNotEmpty) {
      filtered = filtered.where((student) {
        final name = student['name'].toString().toLowerCase();
        final roll = student['roll'].toString().toLowerCase();
        final search = _searchTextController.text.toLowerCase();
        return name.contains(search) || roll.contains(search);
      }).toList();
    }
    
    // Apply attendance filter
    if (_selectedFilter != 'All') {
      filtered = filtered.where((student) {
        return student['attendance'] == _selectedFilter;
      }).toList();
    }
    
    return filtered;
  }
  
  @override
  void initState() {
    super.initState();
    _initializeAnimations();
  }
  
  void _initializeAnimations() {
    _searchController = AnimationController(
      duration: const Duration(milliseconds: 300),
      vsync: this,
    );
    
    _cardController = AnimationController(
      duration: const Duration(milliseconds: 600),
      vsync: this,
    );
    
    _searchTextController = TextEditingController();
    _cardController.forward();
  }
  
  @override
  void dispose() {
    _searchController.dispose();
    _cardController.dispose();
    _searchTextController.dispose();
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
                
                // Search and filters
                _buildSearchAndFilters(),
                
                // Students list
                Expanded(
                  child: _buildStudentsList(),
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
            _accent2.withOpacity(0.05),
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
                  color: _accent2,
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
                  'STUDENTS',
                  style: TextStyle(
                    fontSize: 24,
                    fontWeight: FontWeight.w900,
                    color: _text,
                    letterSpacing: 2,
                  ),
                ),
                Text(
                  '${_filteredStudents.length} Students',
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
                colors: [_accent2, _accent3],
              ),
              borderRadius: BorderRadius.circular(16),
              boxShadow: [
                BoxShadow(
                  color: _accent2.withOpacity(0.5),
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
  
  Widget _buildSearchAndFilters() {
    return Container(
      margin: const EdgeInsets.symmetric(horizontal: 20),
      child: Column(
        children: [
          // Search bar
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 16),
            decoration: BoxDecoration(
              color: _glass,
              borderRadius: BorderRadius.circular(20),
              border: Border.all(
                color: Colors.white.withOpacity(0.1),
                width: 1,
              ),
            ),
            child: Row(
              children: [
                Icon(
                  Icons.search_rounded,
                  color: _accent2,
                  size: 20,
                ),
                const SizedBox(width: 12),
                Expanded(
                  child: TextField(
                    controller: _searchTextController,
                    onChanged: (value) {
                      setState(() {});
                    },
                    style: const TextStyle(
                      color: _text,
                      fontSize: 16,
                      fontWeight: FontWeight.w500,
                    ),
                    decoration: const InputDecoration(
                      hintText: 'Search students...',
                      hintStyle: TextStyle(
                        color: _text2,
                        fontWeight: FontWeight.w400,
                      ),
                      border: InputBorder.none,
                    ),
                  ),
                ),
                if (_searchTextController.text.isNotEmpty)
                  GestureDetector(
                    onTap: () {
                      _searchTextController.clear();
                      setState(() {});
                    },
                    child: Icon(
                      Icons.clear_rounded,
                      color: _text2,
                      size: 20,
                    ),
                  ),
              ],
            ),
          ),
          
          const SizedBox(height: 16),
          
          // Filter chips
          SizedBox(
            height: 40,
            child: ListView.builder(
              scrollDirection: Axis.horizontal,
              itemCount: _filters.length,
              itemBuilder: (context, index) {
                final filter = _filters[index];
                final isSelected = filter == _selectedFilter;
                
                return GestureDetector(
                  onTap: () {
                    HapticFeedback.lightImpact();
                    setState(() {
                      _selectedFilter = filter;
                    });
                  },
                  child: Container(
                    margin: const EdgeInsets.only(right: 12),
                    padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 10),
                    decoration: BoxDecoration(
                      gradient: isSelected
                          ? LinearGradient(
                              colors: [_accent2, _accent3],
                            )
                          : null,
                      color: isSelected ? null : _glass,
                      borderRadius: BorderRadius.circular(20),
                      border: Border.all(
                        color: isSelected
                            ? Colors.transparent
                            : Colors.white.withOpacity(0.1),
                        width: 1,
                      ),
                    ),
                    child: Text(
                      filter,
                      style: TextStyle(
                        fontSize: 14,
                        fontWeight: FontWeight.w700,
                        color: isSelected ? Colors.white : _text2,
                      ),
                    ),
                  ),
                );
              },
            ),
          ),
        ],
      ),
    );
  }
  
  Widget _buildStudentsList() {
    return ListView.builder(
      padding: const EdgeInsets.all(20),
      itemCount: _filteredStudents.length,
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
                child: _buildStudentCard(_filteredStudents[index], index),
              ),
            );
          },
        );
      },
    );
  }
  
  Widget _buildStudentCard(Map<String, dynamic> student, int index) {
    final attendance = student['attendance'] as String;
    Color attendanceColor;
    IconData attendanceIcon;
    
    switch (attendance) {
      case 'Present':
        attendanceColor = _accent4;
        attendanceIcon = Icons.check_circle_rounded;
        break;
      case 'Absent':
        attendanceColor = _accent2;
        attendanceIcon = Icons.cancel_rounded;
        break;
      case 'Late':
        attendanceColor = Colors.orange;
        attendanceIcon = Icons.access_time_rounded;
        break;
      default:
        attendanceColor = _text2;
        attendanceIcon = Icons.help_rounded;
    }
    
    return Container(
      margin: const EdgeInsets.only(bottom: 16),
      decoration: BoxDecoration(
        gradient: LinearGradient(
          colors: [
            (student['color'] as Color).withOpacity(0.05),
            Colors.transparent,
          ],
          begin: Alignment.topLeft,
          end: Alignment.bottomRight,
        ),
        borderRadius: BorderRadius.circular(20),
        border: Border.all(
          color: Colors.white.withOpacity(0.1),
          width: 1,
        ),
      ),
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Row(
          children: [
            // Student photo
            Container(
              width: 60,
              height: 60,
              decoration: BoxDecoration(
                borderRadius: BorderRadius.circular(16),
                border: Border.all(
                  color: (student['color'] as Color).withOpacity(0.5),
                  width: 2,
                ),
              ),
              child: ClipRRect(
                borderRadius: BorderRadius.circular(14),
                child: Image.network(
                  student['photo'] as String,
                  width: 60,
                  height: 60,
                  fit: BoxFit.cover,
                  errorBuilder: (context, error, stackTrace) {
                    return Container(
                      color: _glass,
                      child: Icon(
                        Icons.person_rounded,
                        color: _text2,
                        size: 24,
                      ),
                    );
                  },
                ),
              ),
            ),
            
            const SizedBox(width: 16),
            
            // Student info
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    student['name'] as String,
                    style: const TextStyle(
                      fontSize: 18,
                      fontWeight: FontWeight.w800,
                      color: _text,
                    ),
                  ),
                  const SizedBox(height: 4),
                  Row(
                    children: [
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
                        decoration: BoxDecoration(
                          color: (student['color'] as Color).withOpacity(0.2),
                          borderRadius: BorderRadius.circular(8),
                        ),
                        child: Text(
                          student['roll'] as String,
                          style: TextStyle(
                            fontSize: 11,
                            fontWeight: FontWeight.w700,
                            color: student['color'] as Color,
                          ),
                        ),
                      ),
                      const SizedBox(width: 8),
                      Text(
                        '• ${student['class']}',
                        style: const TextStyle(
                          fontSize: 12,
                          color: _text2,
                          fontWeight: FontWeight.w500,
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 4),
                  Text(
                    student['email'] as String,
                    style: const TextStyle(
                      fontSize: 12,
                      color: _text2,
                      fontWeight: FontWeight.w400,
                    ),
                  ),
                ],
              ),
            ),
            
            // Attendance status
            Container(
              padding: const EdgeInsets.all(8),
              decoration: BoxDecoration(
                color: attendanceColor.withOpacity(0.1),
                borderRadius: BorderRadius.circular(12),
              ),
              child: Icon(
                attendanceIcon,
                color: attendanceColor,
                size: 20,
              ),
            ),
          ],
        ),
      ),
    );
  }
}
