import 'package:flutter/material.dart';

class TvsBrandHeader extends StatelessWidget {
  const TvsBrandHeader({super.key});

  @override
  Widget build(BuildContext context) {
    return Row(
      mainAxisSize: MainAxisSize.min,
      children: [
        Container(
          width: 32,
          height: 32,
          padding: const EdgeInsets.all(4),
          decoration: BoxDecoration(
            color: const Color(0xFF101826),
            borderRadius: BorderRadius.circular(7),
            border: Border.all(color: const Color(0xFFEF4444)),
          ),
          child: Image.asset(
            'assets/tvs-logo.png',
            fit: BoxFit.contain,
            errorBuilder: (_, __, ___) => const Center(
              child: Text(
                'TVS',
                style: TextStyle(
                  fontSize: 10,
                  fontWeight: FontWeight.w800,
                  color: Color(0xFFEF4444),
                ),
              ),
            ),
          ),
        ),
        const SizedBox(width: 10),
        Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          mainAxisSize: MainAxisSize.min,
          children: [
            RichText(
              text: const TextSpan(
                style: TextStyle(
                  fontSize: 12,
                  fontWeight: FontWeight.w800,
                  letterSpacing: 0.5,
                ),
                children: [
                  TextSpan(
                    text: 'TVS SPAREPART ',
                    style: TextStyle(color: Colors.white),
                  ),
                  TextSpan(
                    text: 'SYSTEM',
                    style: TextStyle(color: Color(0xFFEF4444)),
                  ),
                ],
              ),
            ),
            const Text(
              'DEALER MANAGEMENT',
              style: TextStyle(
                fontSize: 9,
                letterSpacing: 0.7,
                color: Color(0xFF94A3B8),
              ),
            ),
          ],
        ),
      ],
    );
  }
}