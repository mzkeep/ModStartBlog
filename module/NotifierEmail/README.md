# 邮件消息通知

基于邮件的消息通知

## 基本信息

- 模块标识：`NotifierEmail`
- 适用端：PC
- 依赖模块：`Vendor:>=1.2.0`
- 安装：`php artisan modstart:module-install NotifierEmail`（数据表由 `Migrate/` 自动创建）
- 启用：后台「模块管理」启用，或在 `config/module.php` 中注册

## 目录结构

| 目录 | 说明 |
| --- | --- |
| `Admin/` | 后台管理控制器与路由 |
| `AdminCli/` | 后台 CLI 接口（Controller + routes.php + api.json） |
| `Core/` | 模块服务提供者（菜单 / 事件 / 业务注册） |
| `Docs/` | 文档 |
| `Temp/` | 截图产物与临时素材（打包排除） |
| `Test/` | 测试与演示数据 |
| `View/` | Blade 模板 |

## 对外能力

- 后台管理：`Admin/routes.php`（挂载在 `/{adminPath}/` 下）
- CLI 接口：`AdminCli/api.json`（挂载在 `/{adminPath}/cli/` 下，见 `module/AdminCli/README.md`）

## 通知内容与邮件专用 HTML

邮件渠道注册为 `NotifierProviders` 中的一个驱动（`EmailNotifierProvider`），业务方通过统一入口调用：

```php
\Module\Vendor\Provider\Notifier\NotifierProvider::notify($biz, $title, $content, $param);
```

- `$content` 支持字符串（HTML 或纯文本）或「字段名 => 值」数组（模板中渲染为表格）。
- `$param['html']`：邮件专用 HTML。传入时会**替代** `$content` 作为邮件正文，`$content` 仍会发给其它渠道（钉钉 / 企业微信只支持 `text`，不会渲染 HTML）。
- `$param['viewUrl'] / viewText`、`processUrl / processText`：邮件底部按钮（查看内容 / 立即处理）。
- 收件人取后台配置 `NotifierEmail_Biz_<biz>`，未配置时回落到 `NotifierEmail_DefaultEmail`。

> 邮件正文里的图片必须使用**公网可访问的绝对地址**（`<img src="https://...">`）。
> 不要用 `data:` base64 内嵌：Gmail 不渲染 data URI 图片，且正文超过约 102KB 会被折叠截断。


## 测试

- Api 测试：`Test/Api/`
- Biz 测试：`Test/Biz/`
- 截图脚本：`Test/ScreenShot.php`（产物 `Temp/ScreenShotImage/pc.<page>.png`）

## 文档索引

- 模块介绍：`Docs/module/content.md`
- 预览图：`Docs/module/preview.md`
- 更新记录：`Docs/release.md`

## 集成说明

其他系统 / 模块集成本模块时，先阅读上面的「对外能力」与文档索引；
需要补充的调用示例、初始化数据、扩展点请写入 `Docs/manual/`（随模块包发布），并在此处登记索引。
