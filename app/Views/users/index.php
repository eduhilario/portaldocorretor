<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Lista de Usuários</h1>
    <a href="/corretor/users/create" class="btn btn-success">
        <i class="bi bi-plus-lg"></i> Novo Usuário
    </a>
</div>

<div class="card card-body mb-4">
    <form method="GET" action="/corretor/users" class="row g-3">
        <div class="col-md-4">
            <label for="tipo" class="form-label">Filtrar por Tipo</label>
            <select name="tipo" id="tipo" class="form-select">
                <option value="">Todos os Tipos</option>

                <option value="administrador" <?php echo ($filtro_tipo == 'administrador') ? 'selected' : ''; ?>>
                    Administrador
                </option>
                <option value="gerente" <?php echo ($filtro_tipo == 'gerente') ? 'selected' : ''; ?>>
                    Gerente
                </option>
                <option value="corretor" <?php echo ($filtro_tipo == 'corretor') ? 'selected' : ''; ?>>
                    Corretor
                </option>
            </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button type="submit" class="btn btn-primary">Filtrar</button>
            <a href="/corretor/users" class="btn btn-link ms-2">Limpar</a>
        </div>
    </form>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>Nome</th>
                <th>Telefone</th>
                <th>Tipo</th>
                <th>Imobiliária</th>
                <th>Gerente</th>
                <th>Último Acesso</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($users)): ?>
                <tr>
                    <td colspan="7" class="text-center">Nenhum usuário encontrado.</td>
                </tr>
            <?php else: ?>
                <?php 
                    // Define o fuso horário para cálculos de data
                    date_default_timezone_set('America/Sao_Paulo'); 
                    $hoje = new DateTime();
                ?>

                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($user['nome_completo']); ?></td>
                        <td><?php echo htmlspecialchars($user['telefone'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars(ucfirst($user['tipo'])); ?></td>

                        <td><?php echo htmlspecialchars($user['imobiliaria_nome'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($user['gerente_nome'] ?? 'N/A'); ?></td>

                        <td>
                            <?php
                            if (empty($user['last_login'])) {
                                echo "Nunca";
                            } else {
                                $ultimoLogin = new DateTime($user['last_login']);
                                $diferenca = $hoje->diff($ultimoLogin);

                                if ($diferenca->days == 0) {
                                    echo "Hoje";
                                } elseif ($diferenca->days == 1) {
                                    echo "Ontem";
                                } else {
                                    echo $diferenca->days . " dias atrás";
                                }
                            }
                            ?>
                        </td>
                        <td>
                            <a href="/corretor/users/edit/<?php echo $user['id']; ?>" class="btn btn-sm btn-primary" title="Editar Usuário">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>