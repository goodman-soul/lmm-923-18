/**
 * 前端首页交互脚本
 */

document.addEventListener('DOMContentLoaded', function() {
    initSidePanel();
    initGroupTabs();
});

/**
 * 初始化侧边面板
 */
function initSidePanel() {
    const moreBtn = document.getElementById('moreBtn');
    const sidePanel = document.getElementById('sidePanel');
    const closeBtn = document.getElementById('closePanel');
    const overlay = sidePanel.querySelector('.panel-overlay');

    // 打开面板
    moreBtn.addEventListener('click', function() {
        sidePanel.classList.add('active');
        document.body.style.overflow = 'hidden';
    });

    // 关闭面板
    function closePanel() {
        sidePanel.classList.remove('active');
        document.body.style.overflow = '';
    }

    closeBtn.addEventListener('click', closePanel);
    overlay.addEventListener('click', closePanel);

    // ESC 键关闭
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && sidePanel.classList.contains('active')) {
            closePanel();
        }
    });
}

/**
 * 初始化分组标签筛选
 */
function initGroupTabs() {
    const tabBtns = document.querySelectorAll('.tab-btn');
    const groupSections = document.querySelectorAll('.group-section');

    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const groupId = this.getAttribute('data-group');

            // 更新激活状态
            tabBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            // 筛选分组
            if (groupId === 'all') {
                groupSections.forEach(section => {
                    section.classList.remove('hidden');
                });
            } else {
                groupSections.forEach(section => {
                    if (section.getAttribute('data-group-id') === groupId) {
                        section.classList.remove('hidden');
                    } else {
                        section.classList.add('hidden');
                    }
                });
            }
        });
    });
}
