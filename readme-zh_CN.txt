=== 离线模式 ===
Contributors: Michele64
Tags: offline, maintenance
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.2.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

让网站离线:管理栏提示、可选择的背景图片,以及带混淆邮件链接的自由文本。

== Description ==

简单的离线模式:访问者会看到离线页面(HTTP 503),管理员仍可像往常一样看到网站。模式启用期间,管理栏中会显示红色提示。

* 使用媒体库中的背景图片
* 带混淆邮件链接的自由文本:[email]name@example.com[/email] 或 [email=name@example.com]链接文字[/email]
* 通过 GitHub 自动更新

== Installation ==

1. 将 `wp-offline-mode` 文件夹上传到 `wp-content/plugins/`。
2. 启用插件。
3. 在 设置 → 离线模式 中进行配置。

== Changelog ==

= 1.2.3 =
* 设置页面:文本栏现在为全宽(与页面标题同宽),高度可拖动调整并会记住。

= 1.2.2 =
* 插件头部:新增 `Update URI`(与插件 URI 相同),使更新来自 GitHub 仓库。

= 1.2.1 =
* 设置页面:标签现在与各自的字段对齐。

= 1.2.0 =
* 新增:蜜罐。离线页面包含一个仅垃圾邮件机器人会读取的隐藏诱饵邮件链接(默认启用;可自定义诱饵地址,默认 spam-trap@您的域名)。

= 1.1.5 =
* 编辑器的电子邮件按钮现在显示信封图标,而不是“@”。

= 1.1.4 =
* 编辑器的电子邮件按钮不再依赖 WordPress 加载外部 TinyMCE 插件文件(在某些环境中不会加载);现在由设置页面的脚本直接添加,可用于“可视化”和“文本”两个标签页。

= 1.1.3 =
* 编辑器中的电子邮件按钮现在始终可见(使用文字“@”,不再依赖图标字体的图标);并在编辑器的“文本”标签页中新增了“@ email”按钮。

= 1.1.2 =
* 新增翻译:西班牙语、葡萄牙语(巴西)、荷兰语、波兰语、日语和简体中文;“已测试到”更新为 WordPress 7.2。

= 1.1.1 =
* 修复:“已测试到”提升到 7.1(消除插件详情中的兼容性警告)。详情弹窗现在显示本地化的 readme-<locale>.txt。更新检查仅在后台和 cron 中运行(Plugin Update Checker 6.0);新增可选常量 OFFLINE_MODE_GITHUB_TOKEN。

= 1.1.0 =
* 新增:文本编辑器工具栏按钮,用于插入混淆的邮件链接(地址和可选的链接文字)。

= 1.0.2 =
* 插件 slug 重命名为 wp-offline-mode(文件夹、主文件、文本域、GitHub 仓库)。

= 1.0.1 =
* 源语言现为英语;德语作为翻译提供。

= 1.0.0 =
* 首次发布。
