@extends('layout')

@section('title', 'GPA Calculator')

@section('content')
<div class="card p-4 shadow">
    <h3 class="text-center mb-4">🎓 GPA Calculator</h3>

    <table class="table table-bordered" id="coursesTable">
        <thead class="table-dark">
            <tr>
                <th>Course Name</th>
                <th>Grade (A-F)</th>
                <th>Credit Hours</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><input type="text" class="form-control" placeholder="e.g. Math"></td>
                <td><input type="text" class="form-control" placeholder="e.g. A"></td>
                <td><input type="number" class="form-control" placeholder="3"></td>
            </tr>
        </tbody>
    </table>

    <div class="d-flex justify-content-between mt-3">
        <button class="btn btn-secondary" onclick="addRow()">Add Course</button>
        <button class="btn btn-primary" onclick="calculateGPA()">Calculate GPA</button>
    </div>

    <div class="alert alert-info mt-4 text-center" id="result">Your GPA will appear here</div>
</div>

<script>
function addRow() {
    const table = document.getElementById('coursesTable').getElementsByTagName('tbody')[0];
    const row = table.insertRow();
    row.innerHTML = `
        <td><input type="text" class="form-control" placeholder="e.g. Physics"></td>
        <td><input type="text" class="form-control" placeholder="e.g. B+"></td>
        <td><input type="number" class="form-control" placeholder="3"></td>
    `;
}

function gradeToPoints(grade) {
    grade = grade.toUpperCase();
    switch(grade) {
        case 'A': return 4.0;
        case 'A-': return 3.7;
        case 'B+': return 3.3;
        case 'B': return 3.0;
        case 'B-': return 2.7;
        case 'C+': return 2.3;
        case 'C': return 2.0;
        case 'D': return 1.0;
        case 'F': return 0.0;
        default: return null;
    }
}

function calculateGPA() {
    const rows = document.querySelectorAll('#coursesTable tbody tr');
    let totalPoints = 0, totalCredits = 0;

    rows.forEach(row => {
        const grade = row.cells[1].querySelector('input').value.trim();
        const credit = parseFloat(row.cells[2].querySelector('input').value);
        const points = gradeToPoints(grade);

        if (points !== null && !isNaN(credit)) {
            totalPoints += points * credit;
            totalCredits += credit;
        }
    });

    if (totalCredits === 0) {
        document.getElementById('result').innerText = 'Please enter valid data.';
        return;
    }

    const gpa = (totalPoints / totalCredits).toFixed(2);
    document.getElementById('result').innerText = `🎓 Your GPA is: ${gpa}`;
}
</script>
@endsection
