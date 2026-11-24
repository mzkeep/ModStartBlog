## 模块介绍

「一键分享」是一个提供网页生成一键分享功能


```mind
一键分享
    分享
        生成页面分享按钮
        支持多个分享平台
    接入
        页面内调用分享视图
```

## 功能特性

- 一键生成网页分享按钮，支持 QQ 等主流分享平台
- 提供 ShareJSView 调用方式，模板中直接引入即可
- 分享内容默认取当前页面标题与链接
- 兼容最新运行环境（Laravel 13 / PHP 8.5）

## 支持网站

- QQ（ `qq` ）
- 微博（ `weibo` ）
- 微信（ `wechat` ）
- QQ空间（ `qzone` ）
- Facebook（ `facebook` ）
- Google（ `google` ）
- Twitter（ `twitter` ）

## 使用方式

在 Blade 模板中通过如下方式调用

```
{!! \Module\ShareJS\View\ShareJSView::buttons() !!}
```

> 默认分享到 weibo,qq,qzone,wechat

或指定分享网站

```
{!! \Module\ShareJS\View\ShareJSView::buttons('weibo,qq') !!}
```

## 更多参考

- [https://github.com/overtrue/share.js](https://github.com/overtrue/share.js)



## 使用场景

- 文章/产品页面一键分享
- 社交媒体内容传播
- 品牌内容曝光推广

{ADMIN_MENUS}