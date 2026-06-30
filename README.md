# 极简导航 - 轻量级网址导航系统

基于 PHP + Nginx + SQLite 构建的轻量级网址导航系统，主打极简前端体验与高效后台管理。

## ✨ 特性

- 🎨 **极简设计**：现代简约风格，低饱和度配色，留白充足
- 📱 **响应式布局**：完美适配桌面端和移动端
- 🚀 **轻量高效**：SQLite 数据库，无需复杂配置
- 🔧 **易于管理**：直观的后台管理界面，支持网址和分组管理
- 🐳 **一键部署**：Docker 容器化部署，开箱即用
- ⚡ **无刷新操作**：AJAX 交互，操作流畅

## 📦 技术栈

- **后端**：PHP 8.2
- **数据库**：SQLite 3
- **Web 服务器**：Nginx
- **前端**：原生 HTML/CSS/JavaScript
- **容器化**：Docker + Docker Compose

## 🚀 快速开始

### 使用 Docker（推荐）

1. 克隆项目到本地
```bash
git clone <your-repo-url>
cd 923
```

2. 启动容器
```bash
docker-compose up -d
```

3. 访问应用
- 前端首页：http://localhost:8080
- 后台管理：http://localhost:8080/admin

4. 停止容器
```bash
docker-compose down
```

### 手动部署

#### 环境要求

- PHP >= 8.0
- SQLite 3 扩展
- Nginx 或 Apache
- PDO 和 PDO_SQLite 扩展

#### 安装步骤

1. 配置 Web 服务器指向项目根目录

2. 确保 `data` 目录有写入权限
```bash
chmod 777 data
```

3. 访问首页，系统会自动创建数据库并初始化数据

## 📂 项目结构

```
.
├── admin/                  # 后台管理
│   ├── index.php          # 仪表盘
│   ├── sites.php          # 网址管理
│   ├── groups.php         # 分组管理
│   └── api/               # API 接口
│       ├── sites.php      # 网址 CRUD
│       └── groups.php     # 分组 CRUD
├── config/                # 配置文件
│   ├── config.php         # 全局配置
│   └── database.php       # 数据库配置
├── static/                # 静态资源
│   ├── css/
│   │   ├── main.css       # 前端样式
│   │   └── admin.css      # 后台样式
│   └── js/
│       ├── main.js        # 前端脚本
│       └── admin.js       # 后台脚本
├── data/                  # 数据库文件目录
├── database/              # 数据库脚本
│   └── init.sql          # 初始化 SQL
├── docker/                # Docker 配置
│   └── nginx/
│       └── default.conf   # Nginx 配置
├── index.php              # 前端首页
├── Dockerfile             # Docker 镜像
├── docker-compose.yml     # Docker Compose 配置
└── README.md              # 项目说明
```

## 🎯 功能说明

### 前端首页

- **推荐网址展示**：卡片式布局展示精选网址
- **滑入式面板**：点击"更多"按钮显示全量网址列表
- **分组筛选**：支持按分组查看网址
- **响应式设计**：自适应各种屏幕尺寸

### 后台管理

- **仪表盘**：数据统计概览，最近添加的网址
- **网址管理**：添加、编辑、删除网址，支持筛选和搜索
- **分组管理**：创建和管理网址分组
- **AJAX 操作**：无刷新提交，即时反馈

## 🎨 界面预览

### 前端首页
- 极简卡片式布局
- 右侧滑入式"更多"面板
- 分组标签筛选

### 后台管理
- 左侧固定导航菜单
- 数据表格展示
- 模态框表单操作

## ⚙️ 配置说明

### 修改网站名称

编辑 `config/config.php`：

```php
define('SITE_NAME', '极简导航');
define('SITE_DESCRIPTION', '轻量级网址导航系统');
```

### 修改推荐网址数量

编辑 `config/config.php`：

```php
define('FEATURED_LIMIT', 8);
```

### 修改访问端口

编辑 `docker-compose.yml`：

```yaml
ports:
  - "8080:80"  # 改为你想要的端口
```

## 🔧 开发指南

### 数据库表结构

**groups 表（分组）**
- id: 主键
- name: 分组名称
- sort_order: 排序
- created_at: 创建时间
- updated_at: 更新时间

**sites 表（网址）**
- id: 主键
- group_id: 所属分组
- title: 网址标题
- url: 网址链接
- description: 描述
- icon: 图标链接
- is_featured: 是否推荐（0/1）
- sort_order: 排序
- created_at: 创建时间
- updated_at: 更新时间

### API 接口

**网址接口** `/admin/api/sites.php`
- GET: 获取网址列表或单个网址
- POST: 添加网址
- PUT: 更新网址
- DELETE: 删除网址

**分组接口** `/admin/api/groups.php`
- GET: 获取分组列表或单个分组
- POST: 添加分组
- PUT: 更新分组
- DELETE: 删除分组

## 📝 注意事项

1. 首次访问会自动创建数据库和示例数据
2. `data` 目录需要有写入权限
3. 删除分组会同时删除该分组下的所有网址
4. 生产环境请关闭 PHP 错误显示（修改 `config/config.php`）

## 🤝 贡献

欢迎提交 Issue 和 Pull Request！

## 📄 许可证

MIT License

## 🔗 相关链接

- [PHP 官方文档](https://www.php.net/)
- [Nginx 官方文档](https://nginx.org/)
- [SQLite 官方文档](https://www.sqlite.org/)
- [Docker 官方文档](https://docs.docker.com/)

---

**Enjoy! 🎉**
