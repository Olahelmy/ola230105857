@extends('layout')

@section('title', 'Calculator')

@section('content')
<div class="card shadow p-4 mx-auto" style="max-width: 400px;">
    <h3 class="text-center mb-3">🧮 Simple Calculator</h3>

    <div class="mb-3">
        <label class="form-label">Number 1:</label>
        <input type="number" id="num1" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Number 2:</label>
        <input type="number" id="num2" class="form-control">
    </div>

    <div class="d-flex justify-content-between mb-3">
        <button class="btn btn-primary w-25" onclick="calc('+')">+</button>
        <button class="btn btn-secondary w-25" onclick="calc('-')">−</button>
        <button class="btn btn-success w-25" onclick="calc('*')">×</button>
        <button class="btn btn-danger w-25" onclick="calc('/')">÷</button>
    </div>

    <div class="alert alert-info text-center" id="result">Result will appear here</div>
</div>

<script>
function calc(op) {
    let n1 = parseFloat(document.getElementById('num1').value);
    let n2 = parseFloat(document.getElementById('num2').value);
    let res = 0;

    if (isNaN(n1) || isNaN(n2)) {
        document.getElementById('result').innerText = 'Please enter both numbers!';
        return;
    }

    switch(op) {
        case '+': res = n1 + n2; break;
        case '-': res = n1 - n2; break;
        case '*': res = n1 * n2; break;
        case '/': res = n2 !== 0 ? n1 / n2 : 'Cannot divide by zero'; break;
    }

    document.getElementById('result').innerText = `Result: ${res}`;
}
</script>
@endsection
