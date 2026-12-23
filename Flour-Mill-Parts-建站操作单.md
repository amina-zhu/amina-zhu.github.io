# 新产品页：Flour Mill Parts（后段 / 后路系统）

> 你要做的这一页，**正文、标题、描述、结构化数据已经全部做好并验证过了**。
> 你只需要把它建到网站上，其余不用写。
>
> 新页面网址：**`https://www.immyhitech.com/Flour-Mill-Parts.html`**

---

## 一、先说清楚这一页卖的是什么

你说的"后段"（rear portion），在行业里叫 **post-milling / 后路**。一袋面粉能卖多少钱，很大程度是这一段决定的：

| 阶段 | 干什么 | 你的设备 |
|---|---|---|
| **配粉 / 混合** | 把制粉车间下来的几路面粉按比例合成一个稳定指标 | 双轴混合机、单轴双对流桨叶混合机 |
| **缓冲 / 储存** | 让磨粉不停机、装车不排队 | 振动卸料器、粉仓 |
| **计量 / 分配** | 按量送到指定仓、指定打包口，并且能记录批次 | 流量平衡器、定量流量秤、微量喂料器、三通阀、气动/电动闸门 |
| **输送** | 全程密闭、不走明口、不扬尘 | 气力输送、螺旋输送机、刮板输送机、斗式提升机、闭风器、脉冲除尘器 |
| **副产物** | 麸皮单独一路走 | 麸皮出口输送机、麸皮分配卸料器 |
| **发放** | 散装罐车或打包 | 打包机、面粉干燥机 |

**结论：这 19 个设备你站上单个产品页都有，但没有一个页面把它们串起来。** 客户搜 "bulk flour handling system" 时找不到你 —— 这就是这一页要补的洞。

---

## 二、一个重要的关键词判断（请你确认）

你说的是 **"FLOUR MILL PARTS"**。我按这个做了，但在标题上做了一个处理，原因你要知道：

**"flour mill parts" 在买家脑子里 = 配件（备件）** —— 磨辊、筛网、轴承这类。
**而这一页讲的是系统（mixer / conveyor / dosing）**，不是一个东西。

| 如果标题只写 "Flour Mill Parts" | 会怎样 |
|---|---|
| 搜的人想找备件 | 进来发现是系统，**跳出** |
| 和你首页的 "Flour Mill Machines & Spare Parts Supplier" | **自己抢自己**的关键词 |

所以我把它写成 **"Flour Mill Parts & Bulk Flour Handling Systems"** —— 保留了你要的 "Flour Mill Parts"，同时用后半段抓住真正会买的搜索词。

> **如果你更想要一个纯"备件"页面**（磨辊、筛网、轴承、磨辊拉丝机……），那是**另一页**的事，不要让这一页兼做。
> `2-in-1-Roller-Grooving-Fluting-Machine.html`、`Bran-Brush.html` 这些其实就是备件内容，将来可以单独组一页。

---

## 三、SEO 标签（全部 7 类，已实测生成）

下面是**真的运行你的 `seo-head.php` 跑出来的输出**，不是手写的。完整原文见 `Flour-Mill-Parts-SEO标签.txt`。

### ① 标题（59 字符，未超 60）

```
Flour Mill Parts & Bulk Flour Handling Systems | WUXI HASEN
```

### ② 描述（151 字符，未超 155）

```
Flour mill parts and bulk flour handling systems: double shaft mixers, dosing and distribution units and pneumatic conveyors for 60-3,000 t/day plants.
```

### ③ 收录指令

```
index, follow, max-image-preview:large
```

### ④ 规范网址

```
https://www.immyhitech.com/Flour-Mill-Parts.html
```

### ⑤ 社交分享卡（OG + Twitter，两套）

| 标签 | 值 |
|---|---|
| `og:type` | website |
| `og:title` | Flour Mill Parts & Bulk Flour Handling Systems \| WUXI HASEN |
| `og:description` | （同描述） |
| `og:url` | https://www.immyhitech.com/Flour-Mill-Parts.html |
| `og:site_name` | WUXI HASEN |
| `og:image` | `https://www.immyhitech.com/Public/images/og-default.jpg`（1200×630，就是你上次做的那张） |
| `twitter:card` | summary_large_image |
| `twitter:title` / `description` / `image` | 同上 |

### ⑥ 结构化数据 JSON-LD

输出 4 个节点：

| 节点 | 内容 |
|---|---|
| `Organization` | 公司名、地址、电话、邮箱、knowsAbout |
| `WebSite` | 站点 |
| `BreadcrumbList` | 首页 → Flour Mill Parts |
| **`FAQPage`** | **6 个问答（这次新增的能力）** |

**关于 FAQPage：** 你的 header 原来不支持 FAQ 结构化数据，我给它加了这段能力（`seo-head.php` 里新增约 20 行）。
FAQ 的文字是**从正文里自动解析出来的**，所以和页面上显示的一字不差 —— 这是 Google 的硬要求，手上写一遍、代码里写一遍就会对不上。

> **没有做 Offer / 价格 / 评分**：B2B 设备不公开报价，你也没有独立第三方评价。乱造评分会被判 spam，可能让全站失去富摘要。

### ⑦ 行业关键词

**不输出 `meta keywords`** —— Google 从 2009 年起完全忽略它，加了只有坏处。关键词是通过标题、描述、H1、正文里的自然出现来体现的。

这一页覆盖的关键词：

```
flour mill parts · bulk flour handling · bulk flour handling systems
double shaft mixer · flour blending · flour dosing
pneumatic conveying · dilute phase · dense phase · rotary airlock
flour distribution · flow balancer · quantitative flow scale
post-milling section · rear section · bran handling
```

---

## 四、页面正文

| 项目 | 值 |
|---|---|
| 文件 | `Flour-Mill-Parts-页面正文.html`（可直接粘贴进后台编辑器） |
| 可读版 | `Flour-Mill-Parts-页面正文.md` |
| 总词数 | **2,914 词** |
| 结构 | 1 个 H1 · 8 个 H2 · 6 个 H3（FAQ） |
| 站内链接 | **22 条**，全部指向你自己站上的真实页面 |
| 机械校验 | ✅ 通过（无空章节、无占位符、每个 H2 ≥150 词、H1 唯一） |

**8 个 H2：**

1. What the rear section of a flour mill actually does
2. Blending and mixing: hitting the same specification every batch
3. Bulk flour dosing, dispensing and distribution
4. Pneumatic conveying for flour and bran
5. Rear-section equipment we supply ← **含 19 行设备对照表，每行链到对应产品页**
6. Sizing a rear-section system: what to send us
7. FAQ: flour mill parts and bulk flour handling
8. Talk to us about your rear section

**写给谁看：** 面粉厂的工程负责人、总包（EPC）、扩产改造的厂长。所以全篇用**采购/工程语言**，不是零售话术。
**定位：** 全文写的是 **supplier（供应商）**，没有一处说 manufacturer —— 和你定的口径一致。

---

## 五、内链计划（这一页能不能排上去，靠这个）

新页面必须**有别的页面指向它**，否则 Google 认为它不重要。按优先级：

### 🥇 第一优先：3 个入口页（必做）

| 从哪个页面 | 怎么加 |
|---|---|
| `/Flour-Mill-Machines.html` | 页面里加一段 + 链接，锚文本用 `bulk flour handling systems` |
| `/Grain-Machines.html` | 同上 |
| 首页 | 导航或首页产品区块加一个入口 |

### 🥈 第二优先：产品页反向指回（19 个）

页面里已链到的这 19 个产品页，**每个页面的正文里加一句**"Part of our bulk flour handling range"，链回 `/Flour-Mill-Parts.html`：

```
DUAL-SHAFT-MIXER · Single-Shaft-Double-Convective-Paddle-Mixer
DOUBLE-SHAFT-DAMPENER-MACHINE · flow-balancer · AUTO-QUANTITATIVE-FLOW-SCALE
Mocro-Feeder · Two-Way-Valve · GATE-PNEUMATIC-GATE-ELECTRIC · VIBRO-DISCHARGER
Flour-refeeder-flour-conveyor · SCREW-CONVEYOR · SCRAPER-CONVEYOR
bucket-elevator-immy-cn · air-locker-immy-cn · PULSE-DUST-JET-FILTER
BRAN-OUTLET-CONVEYOR · Bran-Dispenser-unloader
PACKING-MACHINE-FLOUR-BRAN-STARCH · Flour-Dryer
```

### 🥉 第三优先：相关文章加链接（不用改版，编辑器里加一句就行）

这几篇本来就在讲同样的事，加一个链接最自然：

| 文章 | 为什么相关 |
|---|---|
| `/news/Application-of-Flour-Blending-1.html`（还有 -2、-3） | 讲配粉，就是这一页的第 2 节 |
| `/news/Flow-Balance-Optimizing-Flour-Mill-Operations.html` | 讲流量平衡 |
| `/news/The-Importance-of-Flow-Balance-in-Flour-Milling.html` | 同上 |
| `/news/Reliable-Flow-Control-for-Grain-Distribution.html` | 讲分配 |
| `/news/Precision-Flow-Control-for-Grain-Transportation.html` | 讲输送 |
| `/news/Bulk-FlourStorageDistributionSystemsforIndustrialBakeries.html` | 直接同题 |
| `/news/gate-manual-pneumatic-valve.html` | 讲阀门 |
| 麸皮分配器系列（10 篇 Bran-Dispenser） | 选 2–3 篇加即可，不要全加 |
| 输送机系列（Conveyor-Systems 3 篇） | 同上 |

**加链接的原则：** 一篇里**只加一个**链接到新页面，锚文本自然（如 `bulk flour handling systems`），不要每段都加。

---

## 六、怎么建这一页（后台操作）

**目标：** 在网站上生成一个地址是 `/Flour-Mill-Parts.html` 的页面，内容用 `Flour-Mill-Parts-页面正文.html`。

功能上只有三件事：
1. 新建一个页面（和 `/Flour-Mill-Machines.html` 同一类），**地址栏 / 自定义 URL 填 `Flour-Mill-Parts.html`**
2. 标题填 `Flour Mill Parts & Bulk Flour Handling Systems`
3. 正文切到 **HTML 源码模式**（不是可视化模式），把 `Flour-Mill-Parts-页面正文.html` 全部粘贴进去

> ⚠️ **必须粘在 HTML/源码模式里。** 如果粘在可视化模式，表格会被打散、链接会丢。

**我不确定你后台里"新建页面"具体在哪个菜单** —— 我没有看过那一层界面。
**你截一张后台首页的图给我，我直接告诉你点哪里。**

### 建完之后，还需要两件事才生效

| 事项 | 谁做 | 说明 |
|---|---|---|
| 把新页面加进 `seo-pages.php` | 建站方 | **我已经加好了**（条目已在文件里），他们只要用最新版文件 |
| header 代码装上去 | 建站方 | 还是原来那件没完成的事 |

**也就是说：** 你现在可以把页面内容和 HTML 建好、发出去。等你把 header 代码装上，这一页的标题/描述/FAQ 结构化数据会**自动生效**，不用再动页面。

---

## 七、这一次改动了哪些交付文件

`seo-head.php` 和 `seo-pages.php` **都改了**，交接包已重新打包：

| 文件 | 改动 |
|---|---|
| `seo-head.php` | **新增 FAQPage 结构化数据支持**（约 20 行） |
| `seo-pages.php` | **新增 `/Flour-Mill-Parts.html` 条目**（含 6 组问答），共 51 条 |
| `Flour-Mill-Parts-页面正文.html` | 新页面正文（可直接粘贴） |
| `Flour-Mill-Parts-SEO标签.txt` | 这一页输出的全部标签（验收用） |
| `发给建站方-交接包.zip` | 已更新，含以上全部 |

语言检查：`seo-head.php`、`seo-pages.php` 语法校验通过；JSON-LD 可正常解析。

---

## 八、状态

| 事项 | 状态 |
|---|---|
| 页面标题 | ✅ **已确认** —— `Flour Mill Parts & Bulk Flour Handling Systems`（不再改动） |
| 是否另做纯备件页 | ⏳ 待定。磨辊、筛网、磨辊拉丝机这些内容将来可单独组一页，与本页互不冲突 |
| 后台新建页面的截图 | ⏳ 待提供 —— 用户提供后即可给出逐屏点击指引 |

**标题已定，本文件其余内容不再因标题变动而修改。**
