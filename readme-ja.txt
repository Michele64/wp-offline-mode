=== オフラインモード ===
Contributors: michele64
Tags: offline, maintenance
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.1.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

ウェブサイトをオフラインにします。管理バーのお知らせ、選択可能な背景画像、難読化されたメールリンク付きの自由テキストを備えています。

== Description ==

シンプルなオフラインモードです。訪問者にはオフラインページ(HTTP 503)が表示され、管理者は通常どおりサイトを見られます。モードが有効な間は、管理バーに赤いお知らせが表示されます。

* メディアライブラリの画像を背景に使用
* 難読化されたメールリンク付きの自由テキスト: [email]name@example.com[/email] または [email=name@example.com]リンクテキスト[/email]
* GitHub による自動更新

== Installation ==

1. `wp-offline-mode` フォルダーを `wp-content/plugins/` にアップロードします。
2. プラグインを有効化します。
3. 設定 → オフラインモード で設定します。

== Changelog ==

= 1.1.2 =
* スペイン語、ポルトガル語(ブラジル)、オランダ語、ポーランド語、日本語、中国語(簡体字)の翻訳を追加し、「動作確認済みバージョン」を WordPress 7.2 に更新しました。

= 1.1.1 =
* 修正: 「動作確認済みバージョン」を 7.1 に引き上げました(プラグイン詳細の互換性警告を解消)。詳細ポップアップにローカライズされた readme-<locale>.txt が表示されるようになりました。更新チェックは管理画面と cron でのみ実行されます(Plugin Update Checker 6.0)。任意の定数 OFFLINE_MODE_GITHUB_TOKEN を追加。

= 1.1.0 =
* 新機能: テキストエディターのツールバーに、難読化したメールリンク(アドレスと任意のリンクテキスト)を挿入するボタンを追加。

= 1.0.2 =
* プラグインのスラッグを wp-offline-mode に変更しました(フォルダー、メインファイル、テキストドメイン、GitHub リポジトリ)。

= 1.0.1 =
* ソース言語が英語になりました。ドイツ語は翻訳として提供されます。

= 1.0.0 =
* 最初のリリース。
