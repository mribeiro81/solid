# SOLID

Projetos de estudo em PHP sobre os cinco princípios do SOLID. Cada pasta contém um projeto independente, dedicado a um princípio.

## O que é SOLID

SOLID reúne cinco princípios de design orientado a objetos, organizados por Robert C. Martin. O acrônimo foi criado depois, por Michael Feathers. O objetivo é escrever código mais fácil de entender, testar e alterar.

## Projetos

| Letra | Princípio | Projeto |
|:---:|---|---|
| **S** | Single Responsibility Principle | [app-carrinho-compra](./app-carrinho-compra) |
| **O** | Open/Closed Principle | [app-etl](./app-etl) |
| **L** | Liskov Substitution Principle | [app-poligonos](./app-poligonos) |
| **I** | Interface Segregation Principle | [app-crm](./app-crm) |
| **D** | Dependency Inversion Principle | [app-mensageiro](./app-mensageiro) |

## Estrutura

```text
SOLID/
├── app-carrinho-compra/
├── app-etl/
├── app-poligonos/
├── app-crm/
├── app-mensageiro/
└── README.md
```

Cada projeto tem o seu próprio autoload e não depende dos demais. Entre na pasta do projeto antes de executá-lo:

```bash
cd app-carrinho-compra
```

Se o autoload do projeto for gerado pelo Composer e a pasta `vendor` não existir, execute `composer install`.

## Os princípios

### S - Responsabilidade Única

**Uma classe deve ter apenas um motivo para mudar.**

Em um carrinho de compras, controlar os itens, processar o pedido e enviar o e-mail de confirmação são responsabilidades diferentes. Se tudo fica na mesma classe, uma mudança no e-mail pode quebrar o carrinho.

- **Sinal de violação:** classes que fazem de tudo, difíceis de descrever sem usar "e".
- **Projeto:** [app-carrinho-compra](./app-carrinho-compra)

### O - Aberto/Fechado

**O código deve estar aberto para extensão e fechado para modificação.**

Em um ETL, dar suporte a um novo formato de arquivo deve significar criar uma nova classe, e não alterar as que já funcionam.

- **Sinal de violação:** um `if` ou `switch` que cresce a cada novo tipo.
- **Projeto:** [app-etl](./app-etl)

### L - Substituição de Liskov

**Um subtipo deve poder substituir o seu tipo base sem quebrar o programa.**

O exemplo clássico é o do quadrado que herda de retângulo. Ao mudar a largura do quadrado, a altura também muda, e o código que esperava um retângulo comum passa a calcular a área errada.

- **Sinal de violação:** métodos sobrescritos que mudam o comportamento esperado, ou uso de `instanceof` para tratar uma subclasse de forma diferente.
- **Projeto:** [app-poligonos](./app-poligonos)

### I - Segregação de Interfaces

**Nenhum cliente deve ser forçado a depender de métodos que não utiliza.**

Em um CRM, nem todo cadastro tem os mesmos dados ou operações. Interfaces pequenas permitem que cada classe implemente somente o que faz sentido para ela.

- **Sinal de violação:** métodos vazios ou que só lançam exceção de "não suportado".
- **Projeto:** [app-crm](./app-crm)

### D - Inversão de Dependência

**Módulos de alto nível não devem depender de módulos de baixo nível. Ambos devem depender de abstrações.**

Um mensageiro deve depender de um contrato de envio, e não diretamente de e-mail ou SMS. Assim, o canal pode ser trocado sem alterar a regra de negócio.

- **Sinal de violação:** regras de negócio que criam classes de infraestrutura com `new`.
- **Projeto:** [app-mensageiro](./app-mensageiro)

## Como os princípios se relacionam

- O **SRP** gera classes menores, mais fáceis de estender e substituir.
- O **OCP** costuma ser alcançado com abstrações, que são a base do **DIP**.
- O **LSP** garante que as implementações dessas abstrações sejam realmente intercambiáveis.
- O **ISP** mantém as abstrações pequenas e ajuda a evitar violações do **LSP**.

## Quando usar

Os princípios são guias, e não regras absolutas. Eles compensam em código que muda com frequência ou precisa de testes. Em código simples e estável, abstrações demais só aumentam a complexidade.
