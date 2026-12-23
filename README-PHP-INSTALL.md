# PHP 安装说明

三个文件，放进你网站模板所在的目录（和 `header.php` 同级，或放 `inc/` 里）：

| 文件 | 作用 |
|---|---|
| `seo-head.php` | 输出全部 SEO 标签。**你只需要改这一个文件** |
| `seo-pages.php` | 50 个页面各自的标题/描述/H1。改文案改这里，不改页面文件 |
| `test-seo-head.php` | 验证工具。**验证完请删除** |

---

## 第一步：先验证，别急着改线上

把三个文件上传到服务器，然后浏览器打开：

```
https://www.immyhitech.com/test-seo-head.php
```

不带参数时它会自动跑 5 个测试路径（首页、产品页、两个必须 noindex 的页、一个不存在的页），
把 `seo-head.php` 会输出的内容全部打印出来。**确认输出正常，再动 header 文件。**

单独测某一页：

```
https://www.immyhitech.com/test-seo-head.php?p=/product/High-Plansifter.html
```

确认无误后，**删掉 `test-seo-head.php`**。

---

## 第二步：改 header 文件（唯一的一处改动）

在 `header.php`（或你的 <head> 所在文件）里：

**1. 删掉这三行** —— 因为 `seo-head.php` 会接管它们，留着就会出现重复标签：

```php
<title>...</title>
<meta name="description" content="...">
<meta name="keywords" content="...">      <!-- 这个标签 Google 从 2009 年起就忽略了 -->
```

**2. 在原位置加入**：

```php
<?php include __DIR__ . '/seo-head.php'; ?>
```

> 如果你的 header 本身被 `include` 多次，用 `include_once` 更保险。
> `seo-head.php` 里的函数已经用 `function_exists` 做过保护，重复 include 不会白屏。

---

## 第三步：把 H1 加进页面正文

`seo-head.php` 管的是 `<head>`，管不到正文里的 H1。
你的站上 **40/50 页缺 H1**，要用这个函数补：

```php
<h1><?php echo seo_h1(); ?></h1>
```

每页**只能有一个 H1**。目前有 3 个产品页有 2–5 个 H1，请删到只剩一个。

同理，需要显示的页面标题和描述可以这样取：

```php
<?php echo seo_title(); ?>     <!-- 纯文本，取时要自行 htmlspecialchars 由函数内部处理 -->
<?php echo seo_desc(); ?>
```

---

## 第四步：改这 4 个配置项

打开 `seo-head.php`，顶部 CONFIG 区：

| 变量 | 要做什么 |
|---|---|
| `$SEO_OGIMG` | 换成真实的 1200×630 图片。现在指向 `/images/og-default.jpg`，**这个文件你得真的做出来**。没有它，你的链接发到 WhatsApp 里是空白的 |
| `$SEO_LOGO` | 换成真实 logo 路径 |
| `$SEO_CLAIM_MANUFACTURER` | **先保持 `false`**。你现在站上写着 "Manufacturer"，但你是供应商不是制造商（尤其 STIF 防爆系列是法国的）。保持一致，别在结构化数据里也写错 |
| `$SEO_HREFLANG` | 目前是空的。等你把西语文章配了英文对应页，再按注释格式填进去 |

---

## 五、我验证到了哪一步（以及没验证到的）

这台机器上我装了 PHP 8.2 CLI，做了这些检查：

| 检查 | 结果 |
|---|---|
| `php -l seo-head.php` | ✅ 无语法错误 |
| `php -l seo-pages.php` | ✅ 无语法错误 |
| `php -l test-seo-head.php` | ✅ 无语法错误 |
| 实际执行 50 页查找表 | ✅ 输出正确 |
| robots 判定 | ✅ 8 页 noindex，其余 index |
| canonical 自动生成 | ✅ 每页指向自己，且强制 www + https |
| JSON-LD 是否为合法 JSON | ✅ 5 个测试页全部通过 `json.loads` |
| Product 节点是否含伪造评分/价格 | ✅ 确认不含（刻意不加） |
| 重复 include 是否白屏 | ✅ 已修复，函数用 `function_exists` 保护 |

**发现并修掉的两个真实 bug**（都是运行才暴露、`php -l` 查不出来的）：

1. **`Cannot redeclare seo_h1()` 致命错误** —— 函数没有保护，header 被 include 两次就整页白屏。
2. **Product 结构化数据的 name 变成 55 字符的句子** —— 因为该页有两个 H1，
   工具取到了那个长句。已改为取产品名。

**我没能验证的**：真实的 HTTP 请求环境。
我的测试用 CLI 模拟 `$_SERVER['REQUEST_URI']`，这在绝大多数服务器上和真实请求一致，
但如果你的服务器有特殊 rewrite 规则导致 `REQUEST_URI` 与 URL 不一致，
少数页面的 canonical 可能取错。**所以请务必先跑第一步的 `test-seo-head.php`。**

---

## 六、上线前请备份

```bash
cp header.php header.php.bak
```

改完先刷新 3–5 个不同类型的页面（首页、产品页、文章页），
确认 `<title>`、`canonical`、JSON-LD 都正常，再用 Google 的
[Rich Results Test](https://search.google.com/test/rich-results) 逐页检测结构化数据。
