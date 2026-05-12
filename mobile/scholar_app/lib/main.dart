import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'screens/ScholarWelcomeScreen.dart';
import 'screens/MainNavigationScreen.dart';

void main() {
  runApp(const ScholarApp());
}

class ScholarApp extends StatelessWidget {
  const ScholarApp({Key? key}) : super(key: key);

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'Scholar - School Management',
      debugShowCheckedModeBanner: false,
      theme: ThemeData(
        primarySwatch: Colors.indigo,
        useMaterial3: true,
        scaffoldBackgroundColor: const Color(0xFFF8F9FA),
        brightness: Brightness.light,
      ),
      home: const MainNavigationScreen(),
    );
  }
}
