#!/bin/bash

set -e

NODE_EXPORTER_VERSION="1.10.2"
NODE_EXPORTER_USER="node_exporter"

echo "🔹 Installing Node Exporter v$NODE_EXPORTER_VERSION"

# 1️⃣ Download Node Exporter
wget https://github.com/prometheus/node_exporter/releases/download/v${NODE_EXPORTER_VERSION}/node_exporter-${NODE_EXPORTER_VERSION}.linux-amd64.tar.gz

# 2️⃣ Extract
tar xvf node_exporter-${NODE_EXPORTER_VERSION}.linux-amd64.tar.gz

# 3️⃣ Move binary
sudo mv node_exporter-${NODE_EXPORTER_VERSION}.linux-amd64/node_exporter /usr/local/bin/
sudo chmod +x /usr/local/bin/node_exporter

# 4️⃣ Create node_exporter user
if ! id "$NODE_EXPORTER_USER" &>/dev/null; then
  sudo useradd -rs /bin/false $NODE_EXPORTER_USER
fi

# 5️⃣ Create systemd service
sudo tee /etc/systemd/system/node_exporter.service > /dev/null <<EOF
[Unit]
Description=Node Exporter
After=network.target

[Service]
Type=simple
User=$NODE_EXPORTER_USER
Group=$NODE_EXPORTER_USER
ExecStart=/usr/local/bin/node_exporter
Restart=always
RestartSec=10s

[Install]
WantedBy=multi-user.target
EOF

# 6️⃣ Reload systemd and start service
sudo systemctl daemon-reload
sudo systemctl enable node_exporter
sudo systemctl start node_exporter

# 7️⃣ Open firewall (optional)
sudo ufw allow from 10.10.32.10 to any port 9100 || true

# 8️⃣ Check status
sudo systemctl status node_exporter --no-pager

echo "✅ Node Exporter installed and running on port 9100"
