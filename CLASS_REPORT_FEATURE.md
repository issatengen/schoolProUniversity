# Class Report Card Feature

## Overview
This feature allows you to generate and print comprehensive report cards for an entire class, organized by term and sequences.

## Key Features
- **Class-wide reporting**: Generate reports for all students in a class at once
- **Term-based filtering**: Reports are organized by academic terms, each containing 2 sequences
- **Student rankings**: Automatic ranking of students by overall average
- **Subject analysis**: Detailed performance breakdown by subject and sequence
- **Class statistics**: Aggregated class-level averages per subject
- **Printable format**: Professional, printer-friendly layout

## Database Structure
The feature utilizes the following relationships:
- **SchoolYear** → **Sequence** (one-to-many: 6 sequences per school year)
- **Term** → **Sequence** (one-to-many: 2 sequences per term)
- **Classe** → **Student** (one-to-many)
- **Subject** → **Mark** (one-to-many)
- **Sequence** → **Mark** (one-to-many)

### Academic Calendar Structure
```
School Year (e.g., 2025/2026)
├── Term 1
│   ├── Sequence 1 (SQC1)
│   └── Sequence 2 (SQC2)
├── Term 2
│   ├── Sequence 3 (SQC3)
│   └── Sequence 4 (SQC4)
└── Term 3
    ├── Sequence 5 (SQC5)
    └── Sequence 6 (SQC6)
```

## How to Access

### Route
```
GET /report/class/{classeId}/term/{termId}
```

### Parameters
- `classeId`: The numeric ID of the class
- `termId`: The numeric ID of the term

### Example URL
```
/report/class/1/term/1
```

## Data Displayed

### Class Overview Section
- Total number of students
- Number of sequences in the term
- Average performance per subject for the entire class

### Student Results Table
For each student, displays:
- Rank (sorted by overall average)
- Full name and matricule
- Marks for each sequence in the term
- Overall average across all sequences
- Success rate (percentage of subjects with average ≥ 10)
- Number of passed subjects

### Detailed Student Analysis
For each student, a detailed breakdown showing:
- Individual marks per sequence for each subject
- Subject averages
- Pass/Fail status for each subject

## Calculations

### Student Average
Weighted average across all subjects that have marks:
```
Average = Σ(Subject Average × Coefficient) / Σ Coefficients
```

### Success Rate
Percentage of subjects where the average is ≥ 10:
```
Success Rate = (Passed Subjects / Total Subjects) × 100%
```

### Class Subject Average
Average of all student averages for a given subject:
```
Class Subject Avg = Σ (Student Subject Avg) / Number of Students
```

## Features of the Report

1. **Printable Layout**
   - Professional formatting
   - Print button for easy printing
   - Optimized CSS for printing

2. **Student Ranking**
   - Automatic ranking based on overall average (highest to lowest)
   - Rank displayed for easy identification of top performers

3. **Comprehensive Data**
   - Shows marks for each sequence separately
   - Calculates averages automatically
   - Displays subject credits/coefficients

## Technical Implementation

### Controller Method
- Location: `ReportCartController::classReport()`
- Fetches all students in the specified class
- Collects marks for all sequences in the term
- Calculates aggregated statistics
- Returns data to template

### Template
- Location: `templates/report_cart/class_report.html.twig`
- Renders class statistics
- Displays comprehensive student results table
- Shows detailed per-student subject analysis

## Notes

- A school year consists of **6 sequences** total
- A term consists of **2 sequences** (e.g., a school year has 3 terms)
- Each sequence belongs to one school year
- Marks must be entered in the system before the report can display them
- The report displays only subjects with at least one mark
- Students are automatically ranked by their overall average
