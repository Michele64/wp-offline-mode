=== Modo offline ===
Contributors: Michele64
Tags: offline, maintenance
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.3.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Coloca o site offline: aviso na barra de administração, imagem de fundo selecionável e texto livre com um link de e-mail ofuscado.

== Description ==

Modo offline simples: os visitantes veem uma página offline (HTTP 503) e os administradores veem o site normalmente. Um aviso vermelho aparece na barra de administração enquanto o modo estiver ativo.

* Imagem de fundo da biblioteca de mídia
* Texto livre com um link de e-mail ofuscado: [email]nome@example.com[/email] ou [email=nome@example.com]Texto do link[/email]
* Atualizações automáticas via GitHub

== Installation ==

1. Envie a pasta `wp-offline-mode` para `wp-content/plugins/`.
2. Ative o plugin.
3. Configure-o em Configurações → Modo offline.

== Changelog ==

= 1.3.0 =
* Novo: link direto — uma palavra-código nas configurações gera um link com o qual o cliente vê o site sem fazer login. A visita define um cookie HttpOnly e a palavra-código não fica na barra de endereços. Validade em dias, 0 = até fechar o navegador.
* O cookie contém apenas um hash da palavra-código, nunca a palavra em si; alterar a palavra invalida os links existentes.

= 1.2.5 =
* A caixa de texto agora cresce com o título: no mínimo 620 px de largura, mais larga apenas se o título precisar de mais espaço em uma linha. O texto livre mantém um comprimento legível (60ch).
* Uma caixa alta não é mais cortada: a página rola quando a caixa é mais alta que a janela.

= 1.2.4 =
* Novo: a caixa de texto da página offline pode ser ajustada em largura e altura (campos "Largura" e "Altura" em px; vazio = automático: 620 px de largura, tão alta quanto o texto).
* Página de configurações: o campo de texto volta à coluna normal de rótulos (desfaz a alteração de 1.2.3).

= 1.2.3 =
* Página de configurações: o campo de texto agora ocupa toda a largura (igual ao título da página) e a altura pode ser arrastada e é lembrada.

= 1.2.2 =
* Cabeçalho do plugin: adicionado `Update URI` (igual à URI do plugin), para que as atualizações venham do repositório no GitHub.

= 1.2.1 =
* Página de configurações: os rótulos agora estão alinhados com seus campos.

= 1.2.0 =
* Novo: honeypot. A página offline contém um link de e-mail isca oculto que apenas bots de spam leem (ativado por padrão; endereço isca personalizável, padrão spam-trap@seu-dominio).

= 1.1.5 =
* O botão de e-mail do editor agora mostra um ícone de envelope em vez de um “@”.

= 1.1.4 =
* O botão de e-mail do editor não depende mais de o WordPress carregar um arquivo de plugin TinyMCE externo (o que não acontecia em algumas instalações); agora ele é adicionado diretamente pelo script da página de configurações, nas abas Visual e Texto.

= 1.1.3 =
* O botão de e-mail do editor agora fica sempre visível (um “@” de texto em vez de um ícone que dependia da fonte de ícones) e há também um botão “@ email” na aba Texto do editor.

= 1.1.2 =
* Adicionadas traduções para espanhol, português (Brasil), holandês, polonês, japonês e chinês (simplificado); “Testado até” atualizado para o WordPress 7.2.

= 1.1.1 =
* Correção: “Testado até” elevado para 7.1 (remove o aviso de compatibilidade nos detalhes do plugin). O popup de detalhes agora mostra o readme-<locale>.txt localizado. A verificação de atualizações só é executada no admin e no cron (Plugin Update Checker 6.0); constante opcional OFFLINE_MODE_GITHUB_TOKEN.

= 1.1.0 =
* Novo: botão na barra de ferramentas do editor de texto para inserir um link de e-mail ofuscado (endereço e texto do link opcional).

= 1.0.2 =
* Slug do plugin renomeado para wp-offline-mode (pasta, arquivo principal, text domain, repositório do GitHub).

= 1.0.1 =
* O idioma de origem agora é o inglês; o alemão é fornecido como tradução.

= 1.0.0 =
* Versão inicial.
