<x-main-layout pageTitle="Countries and Capitals">
    <div class="container">

        <x-question :country="$country" :currentQuestion="$currentQuestion" :totalQuestions="$totalQuestions"/>

        <div class="text-center fs-3 mb-3">
            Correct answer: <span class="text-info">{{ $correct_answer }}</span>
        </div>

        <div class="text-center fs-3 mb-3">
            Your answer: <span class="{{ $correct_answer != $choice_answer ? 'text-danger' : 'text-success' }}">{{ $choice_answer }}</span>
        </div>
        
    </div>

    <!-- cancel game -->
    <div class="text-center mt-5">
        <a href="{{ route('next_question') }}" class="btn btn-primary mt-3 px-5">NEXT</a>
    </div>
</x-main-layout>