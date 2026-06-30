# 更新日志

## 2026-01-25 更新

### 🔒 新增功能

1. **管理员登录系统**
   - 默认账号：admin
   - 默认密码：admin123
   - 访问后台需先登录：http://localhost:8080/admin/

2. **密码修改功能**
   - 在后台左侧菜单中选择"修改密码"
   - 首次修改密码后，新密码将保存到数据库
   - 支持随时修改密码

3. **安全增强**
   - 所有后台页面和API都需要登录验证
   - Session 管理，防止未授权访问
   - 密码使用 password_hash 加密存储

### 🔧 修复问题

1. **导航链接修复**
   - 修复了后台链接端口丢失的问题
   - 所有链接改为相对路径
   - 确保在任何端口下都能正常跳转

2. **静态资源路径优化**
   - 统一使用相对路径引用CSS和JS
   - 避免端口配置导致的资源加载失败

### 📋 使用说明

#### 首次登录
1. 访问：http://localhost:8080/admin/
2. 输入默认账号密码（admin / admin123）
3. 登录成功后进入管理后台

#### 修改密码
1. 点击左侧菜单"修改密码"
2. 输入原密码和新密码
3. 点击"保存修改"

#### 退出登录
- 点击左侧菜单"退出登录"即可

### 🗄️ 数据库变更

新增 `admins` 表：
```sql
CREATE TABLE IF NOT EXISTS admins (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
```

### 📝 注意事项

1. 首次使用默认账号登录后，建议立即修改密码
2. 如需重置密码，删除 `data/navigation.db` 文件中的 admins 表记录即可恢复默认密码
3. 所有管理操作都需要登录后才能进行
