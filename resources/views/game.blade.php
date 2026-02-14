<x-main-layout pageTitle="Countries & Capitals Quiz">

<div class="container">

    {{-- to passando para a view (o componente) question os campos que estao vindo da funcao game que esta passando os dados pra ca --}}
    <x-question :country="$country" :currentQuestion="$currentQuestion" :totalQuestions="$totalQuestions"/>
        <div class="row">
            
            {{-- mesma coisa aqui, na funcao game as respostas estao vinculadas ao compente app/Components/Answer e passando elas pra ca --}}
            @foreach ($answers as $answer)
                <x-answer :capital="$answer" />
            @endforeach

        </div>
    </div>

    <!-- cancel game -->
<div class="text-center mt-5">
    <a href="#" class="btn btn-outline-danger mt-3 px-5">CANCELAR JOGO</a>
</div>

</x-main-layout>