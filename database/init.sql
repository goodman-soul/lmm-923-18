-- 创建分组表
CREATE TABLE IF NOT EXISTS groups (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(100) NOT NULL,
    sort_order INTEGER DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- 创建网址表
CREATE TABLE IF NOT EXISTS sites (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    group_id INTEGER NOT NULL,
    title VARCHAR(200) NOT NULL,
    url VARCHAR(500) NOT NULL,
    description TEXT,
    icon VARCHAR(500),
    is_featured INTEGER DEFAULT 0,
    sort_order INTEGER DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (group_id) REFERENCES groups(id) ON DELETE CASCADE
);

-- 创建索引
CREATE INDEX idx_sites_group_id ON sites(group_id);
CREATE INDEX idx_sites_featured ON sites(is_featured);

-- 插入默认分组
INSERT INTO groups (name, sort_order) VALUES 
    ('常用工具', 1),
    ('开发资源', 2),
    ('社交媒体', 3),
    ('新闻资讯', 4);

-- 插入示例网址
INSERT INTO sites (group_id, title, url, description, is_featured, sort_order) VALUES 
    (1, 'Google', 'https://www.google.com', '全球最大的搜索引擎', 1, 1),
    (1, 'GitHub', 'https://github.com', '全球最大的代码托管平台', 1, 2),
    (1, 'ChatGPT', 'https://chat.openai.com', 'AI 对话助手', 1, 3),
    (2, 'Stack Overflow', 'https://stackoverflow.com', '程序员问答社区', 1, 4),
    (2, 'MDN', 'https://developer.mozilla.org', 'Web 开发文档', 0, 5),
    (2, 'W3Schools', 'https://www.w3schools.com', '在线编程教程', 0, 6),
    (3, 'Twitter', 'https://twitter.com', '社交媒体平台', 0, 7),
    (3, 'Reddit', 'https://reddit.com', '社交新闻聚合', 0, 8),
    (4, 'Hacker News', 'https://news.ycombinator.com', '科技新闻社区', 0, 9),
    (4, 'TechCrunch', 'https://techcrunch.com', '科技新闻媒体', 0, 10);
