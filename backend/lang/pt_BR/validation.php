<?php

// Só as regras usadas pela aplicação; as demais caem no inglês padrão.
return [
    'confirmed' => 'A confirmação de :attribute não confere.',
    'email' => 'Informe um e-mail válido.',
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
    ],
];
