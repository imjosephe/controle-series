<x-layout title="Nova Série">
    <form action="{{ route('series.store') }}" method="post">
    @csrf
    
    <div class="row mb-3">

        <div class="col-8">
            <label for="nome" class="form-label">Nome:</label>
            <input type="text" 
                autofocus
                id="nome" 
                name="nome" 
                class="form-control" 
                value="{{ old('nome') }}">
        </div>
        <div class="col-2">
            <label for="seasons_qty" class="form-label">N. Temporadas:</label>
            <input type="text" 
                id="seasons_qty" 
                name="seasons_qty" 
                class="form-control" 
                value="{{ old('seasons_qty') }}">
        </div>
        <div class="col-2">
            <label for="episodes_per_season" class="form-label">Eps. / Temporada:</label>
            <input type="text" 
                id="episodes_per_season" 
                name="episodes_per_season" 
                class="form-control" 
                value="{{ old('episodes_per_season') }}">
        </div>
    </div>
    <button class="btn btn-primary">
        Adicionar
    </button>
</form>
</x-layout>
