<?php

// Só as regras usadas pela aplicação; as demais caem no inglês padrão.
return [
    'array' => 'O campo :attribute precisa ser uma lista.',
    'confirmed' => 'A confirmação de :attribute não confere.',
    'date_format' => 'Informe :attribute no formato AAAA-MM-DD.',
    'email' => 'Informe um e-mail válido.',
    'in' => 'O valor de :attribute não é válido.',
    'list' => 'O campo :attribute precisa ser uma lista.',
    'max' => [
        'string' => 'O campo :attribute aceita no máximo :max caracteres.',
    ],
    'min' => [
        'string' => 'O campo :attribute precisa de pelo menos :min caracteres.',
    ],
    'required' => 'O campo :attribute é obrigatório.',
    'string' => 'O campo :attribute precisa ser um texto.',
    'unique' => 'Este :attribute já está em uso.',

    'attributes' => [
        'name' => 'nome',
        'email' => 'e-mail',
        'password' => 'senha',
        'titulo' => 'título',
        'descricao' => 'descrição',
        'data_evento' => 'data do evento',
        'forma' => 'forma de acerto',
        'nome_grupo' => 'nome do grupo',
        'participantes.*.nome' => 'nome do participante',
    ],
];
