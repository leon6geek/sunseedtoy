# Sunseed Toys 网站重做策略

## 1. 客户画像与痛点

| 客户画像 | 主要痛点 | 网站上的对应设计 |
|---|---|---|
| 进口商 / 分销商（欧美、拉美、俄语区、中东） | 怕遇到贸易商而不是工厂；清关和合规文件（EN71、ASTM F963、CPC）；返单质量不稳定；要算装柜和到岸成本 | 首页和关于页明确写“制造商 + 自有品牌”；5 大品类可拼柜；产品页公开货号、产品尺寸、外箱尺寸和装箱数；审核资质独立展示；有合规指南文章 |
| 连锁零售 / 大卖场采购 | 供应商必须通过社会责任审核；季节档期不能误；包装要在货架上卖得动；需要独家款 | BSCI / SQP / WCA / ISO 和 Walmart 参考放在首屏信任条；“季节性项目”模块（复活节、情人节、圣诞日历）；自有品牌 Baby Sweet Love、Fun Star，也可以做独家包装 |
| 亚马逊 / TikTok Shop / 独立站卖家 | 爆款周期短；要能拍短视频的新品；要贴牌和差异化；平台要合规文件；起订量要能试单 | ASMR、慢回弹、发光、盲盒等卖点写进品类页；“主机 + 补充装”的组合提示；OEM/ODM 独立页面；询价表单里有买家类型和是否贴牌 |
| 礼品店 / 一元店 / 派对和促销品 | 单价敏感；要款式多；要能放收银台的展示盒 | 12、24、40 只装展示盒和吸塑卡信息放在产品规格里；强调混装和多款随机 |

## 2. 转化路径

1. 访客从 Google、AI 搜索或展会进入品类页或产品页。
2. 产品页给出货号和规格，用“加入询价单”代替购物车，可以一次加多个货号并填目标数量。
3. 询价页收集买家类型、市场、年采购量、是否 OEM，方便业务员按客户优先级跟进。
4. 每页都有目录下载和询价 CTA，手机端底部固定“获取报价”按钮。
5. 已埋 GA4 事件名：`add_to_inquiry`、`generate_lead`、`catalog_download`（接入 GA4 后自动生效）。

## 3. SEO

- 结构：首页 → 5 个品类页 → 139 个产品/系列页，每页独立 title、description、canonical、面包屑。
- 每个货号一个 URL（如 `/products/squishy-stress-toys/8790-butter-squishy-crunchy-slow-rising/`），覆盖“货号 + 品名 + wholesale”这类长尾词。
- 结构化数据：Organization、WebSite、BreadcrumbList、Product、CollectionPage + ItemList、FAQPage、ExhibitionEvent、Article、DigitalDocument。
- 图片全部转 WebP（原图 1-3MB，现在约 50-150KB），带描述性 alt。
- 自动生成 sitemap.xml 和 robots.txt。
- 3 篇采购指南用于获取信息类搜索流量：玩具安全标准、捏捏乐批发指南、太空沙/史莱姆采购清单。

## 4. GEO（让 ChatGPT、Perplexity、Claude、Google AI 引用我们）

- `/llms.txt` 和 `/llms-full.txt`：给大模型的公司摘要和完整产品清单。
- robots.txt 明确允许 GPTBot、ClaudeBot、PerplexityBot、Google-Extended 等 AI 爬虫。
- 每个品类页和指南开头有一段“直接答案”（answer box），便于 AI 摘取。
- 公司事实集中在 `src/data/company.ts`，页面、结构化数据和 llms.txt 都从这里读取，保证说法一致。
- FAQ 用问答格式并带 FAQPage 结构化数据。

## 5. 上线前需要确认（待 Ricky 提供）

- [ ] 完整手机号 / WhatsApp（目录上是“86 1382586130”，少一位）
- [ ] 工厂地址、成立年份、厂房面积、员工数、年产能
- [ ] 标准 MOQ、打样政策、交期、付款方式（FAQ 现在写的是“报价时确认”）
- [ ] 能否对外说“可提供 EN71 / ASTM 报告”和“可贴牌”
- [ ] Walmart 关系的准确说法（供应商？合作过？）
- [ ] 询盘通知收件邮箱（wp-config 里的 `SUNSEED_INQUIRY_TO`，默认 emma@sunseedtoy.com）和发信方式（SMTP 插件或主机邮件）
- [ ] 现网 WordPress 主机、staging 地址、PHP 版本、是否已装 GeneratePress / SEO 插件（新站由 sunseed-core 统一输出 SEO，需停用其他 SEO 插件的 meta/schema 输出）
- [ ] 版权风险：14-18 寸娃娃目录第 11-12 页的公主款（类似迪士尼角色）已从网站和下载 PDF 中移除；捏捏乐目录里 8726 款（球星卡通形象）没有上架为产品页，但还在原版 squeeze 目录 PDF 里，需要决定是否保留

## 6. 技术架构（2026-12-18 改为 WordPress）

WordPress + 官方 GeneratePress 父主题 + 自有子主题 `sunseed-gp-child`；内容模型、公司事实、SEO/GEO、询盘处理放在 mu-plugin `sunseed-core`，换主题不丢数据和 SEO。详见 `README.md`、`AGENTS.md`、`docs/IA_LOCK.md`。旧的 Astro 静态版保留在 commit 3172100。

## 7. 后续建议

1. 接入 Google Search Console、Bing Webmaster、GA4。
2. 增加西班牙语、俄语、阿拉伯语版本（hreflang），对应已有的拉美、俄语区、中东客户。
3. 每个爆款补一段 15 秒产品视频（VideoObject 结构化数据），同时用于 TikTok / YouTube Shorts。
4. 每月发 2 篇采购指南或趋势文章，持续积累长尾流量。
5. 补充真实工厂照片、生产线、质检和展会照片。
