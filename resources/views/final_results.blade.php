<x-main-layout pageTitle="Countries and Capitals">
    <div class="container">

        <div class="text-center fs-3 mb-3">
            <p class="text-info">RESULTADOS FINAIS</p>
        </div>

        <div class="row fs-3">
            <div class="col text-end">Total questions:</div>
            <div class="col text-info">{{ $total_questions }}</div>
        </div>
        <div class="row fs-3">
            <div class="col text-end">Right answers:</div>
            <div class="col text-success">{{ $correct_answers }}</div>
        </div>
        <div class="row fs-3">
            <div class="col text-end">Wrong answers:</div>
            <div class="col text-danger">{{ $wrong_answers }}</div>
        </div>
        <div class="row fs-1">
            <div class="col text-end">Final score:</div>
            <div class="col {{ $percentage < 50 ? 'text-danger' : 'text-success' }}">{{ $percentage }}%</div>
        </div>
        
    </div>

    <!-- restart game -->
    <div class="text-center mt-5">
        <a href="{{ route('start_game') }}" class="btn btn-primary mt-3 px-5">Back to Home</a>
    </div>
</x-main-layout>