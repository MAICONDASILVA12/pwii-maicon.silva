<?php

class Humano {

    public $nome = "Ana";
    public $idade = 28;

    public function falar($frase) {
        echo $this->nome . " diz: \"" . $frase . "\"<br>";
    }

}

class Professor extends Humano {

    public $formacao = "Letras";
    public $turma = "2º Ano B";

    public function aplicarProva() {
        echo "O(A) professor(a) " . $this->nome . " (" . $this->formacao . ") está aplicando prova para a turma " . $this->turma . ".<br>";
    }

}

$prof = new Professor;

// Valores herdados da classe pai (Humano)
echo "Nome: " . $prof->nome . "<br>";
echo "Idade: " . $prof->idade . "<br>";

// Valores da classe filha (Professor)
echo "Formação: " . $prof->formacao . "<br>";
echo "Turma: " . $prof->turma . "<br><br>";

// Utilizando os métodos
$prof->falar("Bom dia, pessoal! Guardem o material.");
$prof->aplicarProva();