<h1>Cadastrar Novo Usuário</h1>
<hr>

<form action="/corretor/users/store" method="POST" enctype="multipart/form-data">

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="nome_completo" class="form-label">Nome Completo</label>
            <input type="text" class="form-control" id="nome_completo" name="nome_completo" required>
        </div>
        <div class="col-md-6 mb-3">
            <label for="email" class="form-label">Email (Login)</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <label for="senha" class="form-label">Senha</label>
            <input type="password" class="form-control" id="senha" name="senha" required>
        </div>
        <div class="col-md-4 mb-3">
            <label for="telefone" class="form-label">Telefone</label>
            <input type="tel" class="form-control" id="telefone" name="telefone" value="+55" required>
        </div>
         <div class="col-md-4 mb-3">
            <label for="creci" class="form-label">CRECI (Opcional)</label>
            <input type="text" class="form-control" id="creci" name="creci">
        </div>
    </div>

     <div class="row">
         <div class="col-md-6 mb-3">
            <label for="tipo" class="form-label">Tipo de Usuário</label>
            <select class="form-select" id="tipo" name="tipo" required>
                <option value="" selected disabled>Selecione...</option>
                <option value="administrador">Administrador</option>
                <option value="gerente">Gerente</option>
                <option value="corretor">Corretor</option>
            </select>
        </div>
         <div class="col-md-6 mb-3">
            <label for="foto" class="form-label">Foto (Opcional)</label>
            <input class="form-control" type="file" id="foto" name="foto">
        </div>
    </div>

<hr>
    <h5 class="text-muted">Informações Adicionais</h5>

     <div class="mb-3">
        <label for="imobiliaria_id" class="form-label">Imobiliária</label>
        <select class="form-select" id="imobiliaria_id" name="imobiliaria_id">
            <option value="" selected disabled>Selecione a imobiliária...</option>

            <?php foreach ($imobiliarias as $imobiliaria): ?>
                <option value="<?php echo $imobiliaria['id']; ?>">
                    <?php echo htmlspecialchars($imobiliaria['nome']); ?>
                </option>
            <?php endforeach; ?>

        </select>
    </div>

     <div class="mb-3">
        <label for="gerente_id" class="form-label">Gerente Responsável (para Corretores)</label>
        <select class="form-select" id="gerente_id" name="gerente_id" disabled>
             <option value="" selected>Selecione uma imobiliária primeiro</option>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Salvar Usuário</button>
    <a href="/corretor/" class="btn btn-secondary">Cancelar</a>

</form>