<div align="center">  
  <a href="README.md"   >   TR <img style="padding-top: 8px" src="https://raw.githubusercontent.com/yammadev/flag-icons/master/png/TR.png" alt="TR" height="20" /></a>  
  <a href="README-EN.md"> | EN <img style="padding-top: 8px" src="https://raw.githubusercontent.com/yammadev/flag-icons/master/png/US.png" alt="EN" height="20" /></a>  
  <a href="README-CN.md"> | CN <img style="padding-top: 8px" src="https://raw.githubusercontent.com/yammadev/flag-icons/master/png/CN.png" alt="CN" height="20" /></a>  
  <a href="README-AZ.md"> | AZ <img style="padding-top: 8px" src="https://raw.githubusercontent.com/yammadev/flag-icons/master/png/AZ.png" alt="AZ" height="20" /></a>  
  <a href="README-DE.md"> | DE <img style="padding-top: 8px" src="https://raw.githubusercontent.com/yammadev/flag-icons/master/png/DE.png" alt="DE" height="20" /></a>  
  <a href="README-FR.md"> | FR <img style="padding-top: 8px" src="https://raw.githubusercontent.com/yammadev/flag-icons/master/png/FR.png" alt="FR" height="20" /></a>  
  <a href="README-AR.md"> | SA <img style="padding-top: 8px" src="https://raw.githubusercontent.com/yammadev/flag-icons/master/png/SA.png" alt="AR" height="20" /></a>  
  <a href="README-NL.md"> | NL <img style="padding-top: 8px" src="https://raw.githubusercontent.com/yammadev/flag-icons/master/png/NL.png" alt="NL" height="20" /></a>  
</div>

Domainnameapi.com WHMCS 插件模块
==============================

此模块使用 `domainnameapi.com` API，允许您在 WHMCS 中管理所有域名。通过此模块，您可以获得以下功能：

* 查看所有域名
* 批量同步
* 批量导入
* 批量联系人更改
* 批量 NS 更改
* 批量隐私和域名锁定编辑
* 批量确认或取消传入和传出的转移
* 将在其他注册商处已付费续费的域名自动迁移到 Domain Name API
* 查看余额变动
* 在页面顶部显示连接和同步问题

## 📦 下载 — 请务必使用 Releases！

⬇️ **在此获取最新的已测试版本：https://github.com/domainreseller/dna-extended/releases/latest**

> ⚠️ 请**不要**使用绿色的 **Code → Download ZIP** 按钮 — 它下载的是未经处理的开发分支。Release 包经过版本管理和测试，可直接用于生产环境。

要求
----

* WHMCS 7.0 或更高版本
* PHP 7.4 或更高版本（需要启用 Curl 扩展）
* 已激活并配置 domainnameapi 注册商模块

安装
----

1. 将下载的文件上传到您的 WHMCS 服务器目录中（应位于 `whmcs_directory/modules/Addons/dnaextended` 目录下）。
2. 登录 WHMCS 管理面板。
3. 转到 "系统设置" > "插件模块" 或在 WHMCS 8.0 之前转到 "设置" > "插件模块"。
4. 您会看到 DNA Extended 模块，请激活它并选择哪个管理员组应具有权限在配置中进行更改。

## 🔑 API 凭据 — Reseller ID 与 API Key

本插件使用 `domainnameapi` 注册商模块中配置的凭据。请在该模块的 **Reseller ID** 字段中填写形如 `xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx` 的 Reseller ID，在 **API Key** 字段中填写你的 API Key。

> 💡 你可以在 DomainNameAPI 面板的 **API 设置** 中找到你的 **Reseller ID** 和 **API Key**。
> ⚠️ 这些是 **API 凭据** — 你登录面板所用的账户信息在此**无法使用**。

配置
----

1. 在左侧菜单中选择 "插件" 选项，然后点击 "DNA Extended"。
2. 在下一个页面中点击 "设置"。
3. 为了使系统正常工作，需要定期同步所有域名。请根据显示的信息设置 Cron 任务（根据您的系统，Cron 的设置可能有所不同。[cPanel 设置 Cron](https://www.youtube.com/watch?v=t5mjWGegE-g) | [Plesk 设置 Cron](https://www.youtube.com/watch?v=ur1_ua9TMXs)）。
4. 点击 "Cron 手动运行" 来一次性同步所有域名。

使用
--

### 查看和过滤所有域名

- 点击 "所有域名" 按钮查看您的所有域名。
- 您可以搜索并根据其状态进行筛选。
- 选择顶部的复选框以执行操作，或点击左侧的相关按钮。
- 确认操作。

### 批量导入域名

- 点击 "导入" 按钮，进入可以导入域名的页面。
- 此功能仅适用于在 WHMCS 上尚未分配给任何用户的域名。
- 为每个域名选择相应的客户。
- 确认操作。

### 域名之间的批量同步

- 单击 "同步" 按钮，将更新相关域名在 DNA 面板和 WHMCS 中的信息。如果域名不匹配，它将仅在 DNA 上同步。
- 匹配的域名将与 WHMCS 中的 "注册商、到期日和状态" 信息同步。

### 域名之间的批量联系人更改

- 选择要更改联系人信息的域名。
- 输入联系人信息，并选择与注册人相同的选项块（如果需要）。
- 确认操作。

### 域名之间的批量 NS 更改

- 选择要更改名称服务器（NS）的域名。
- 输入新的名称服务器。
- 确认操作。

### 域名之间的批量隐私和域名锁定更改

- 选择要更改隐私和域名锁定的域名。
- 输入新值。
- 确认操作。

### 确认或取消域名的传入和传出转移

- 选择要确认或取消的域名的传入和传出转移。
- 确认操作。

### 续费时将域名迁移到 Domain Name API

当客户为其他注册商处的域名支付续费时，本插件不会在原注册商处续费，而是将域名转移到 Domain Name API。转移会将域名有效期延长 1 年，因此客户只需支付一次续费。此功能默认**关闭**。

1. 打开“Domain Move”选项卡。
2. 输入要迁出的注册商模块名称，用逗号分隔。
3. 输入距离到期至少需要剩余的天数（默认 15，可以为 0）以及域名后缀。
4. 如有需要，可先选择“Test”模式；该模式不执行任何操作，只写入 WHMCS 活动日志。
5. 将模式设为“On”并保存。

- **不符合条件**的域名会照常在原注册商处续费，原因会显示在列表中。`.tr` 后缀、多年续费以及注册未满 60 天的域名不会迁移。
- **如果出现问题**，域名不会自动续费，而是等待您的决定。您可以在列表中重试迁移、在原注册商处续费或关闭该记录。请在到期前检查等待中的域名。

> ⚠️ WHMCS 的 cron 必须正常运行。转移费用将从您的 Domain Name API 余额中扣除。

#### 转移如何进行？

1. **客户支付续费。** 插件会介入，**不会**向原注册商发送续费请求。域名进入队列，到期日不变。
2. **在原注册商处做准备。** WHMCS 的 cron 运行时，会解除转移锁，关闭隐私保护（如已开启），并获取转移码（EPP）。
3. **转移开始。** 如果转移码有效，将在 Domain Name API 发起转移。WHMCS 中的注册商变为 `domainnameapi`，状态变为 `Pending Transfer`。
4. **跟踪转移。** 大约每 6 小时检查一次状态。由于原注册商的确认期，转移可能需要几天。
5. **转移完成。** 状态变为 `Active`，到期日取自 Domain Name API（已延长 1 年），并重新启用锁定；如果之前开启了隐私保护，也会重新启用。

**示例:**

| 阶段 | 注册商 | 到期日 |
|---|---|---|
| 支付续费前 | 原注册商 | 2027-01-07 |
| 已支付，排队中 | 原注册商 | 2027-01-07 |
| 转移进行中 | domainnameapi | 2027-01-07 |
| 已完成 | domainnameapi | **2028-01-07** |

- **如果无法获取转移码**或转移码无效，您可以在列表中自行输入。
- **如果转移未能开始或被取消**，域名在 WHMCS 中会恢复到原注册商并重新锁定，系统会通知您并等待您的决定。
- 为避免服务中断，使用原注册商自有域名服务器的域名不会迁移，由您决定。 仅当域名服务器名称包含模块名称时，插件才能自动识别；其他的请填写到“Do not move domains whose nameserver contains”设置中。

### 余额变动

- 余额与付款选项卡显示您的余额和最近的变动，每页 10 条。

### 问题提示栏

- 如果无法连接 Domain Name API、您的 IP 地址未被允许、域名列表无法刷新，或有迁移在等待您的决定，页面顶部会显示原因和处理方法。
