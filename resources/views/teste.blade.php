<div class="card border-secondary my-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>{{ $saudacao }}! Painel Server-Side (Laravel Blade)</span>
        <span class="badge bg-success">Acorn Online</span>
    </div>

    <div class="card-body">
        <div class="alert alert-success mb-3">
            <p class="mb-1"><strong>{{ $mensagem }}</strong></p>

            @if ($mostrarSite)
                <small>Site: {{ $nomeSite }}</small>
            @endif
        </div>

        <div class="row g-2">
            @foreach ($metricas as $rotulo => $valor)
                <div class="col-6 col-md-3">
                    <div class="p-2 border rounded bg-light text-center">
                        <small class="text-muted d-block">{{ $rotulo }}</small>
                        <strong>{{ $valor }}</strong>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>