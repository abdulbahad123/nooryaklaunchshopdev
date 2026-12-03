/**
 * config.js (ESM version)
 * Compatible with Node.js 18/20/22/24
 * Automatically reads database credentials from .env files with environment variable overrides
 */

import fs from "fs";
import os from "os";
import path from "path";
import { fileURLToPath } from "url";

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

let osUsername = "";
try {
  osUsername = os.userInfo().username || "";
} catch (e) {}

const candidateRoots = Array.from(
  new Set(
    [
      process.env.CPANEL_USER || "",
      osUsername && !["root", "SYSTEM", "Administrator"].includes(osUsername) ? osUsername : "",
    ].filter(Boolean)
  )
);

const candidateEnvPaths = [
  path.join(__dirname, "../Install/.env"),
  path.join(__dirname, "../.env"),
  path.join(__dirname, ".env"),
  ...candidateRoots.flatMap((u) => [
    `/home/${u}/whatsappbulk.saasreselling.com/Install/.env`,
    `/home/${u}/public_html/whatsappbulk.saasreselling.com/Install/.env`,
    `/home/${u}/public_html/tools.saasreselling.in/whatsappautomationtool/Install/.env`,
    `/home/${u}/tools.saasreselling.in/whatsappautomationtool/Install/.env`,
    `/home/${u}/public_html/saasreselling.com/Install/.env`,
    `/home/${u}/saasreselling.com/Install/.env`,
    `/home/${u}/public_html/.env`,
  ]),
];

const envVars = {};

for (const envPath of candidateEnvPaths) {
  try {
    if (fs.existsSync(envPath)) {
      const lines = fs.readFileSync(envPath, "utf8").split(/\r?\n/);
      for (const line of lines) {
        const trimmed = line.trim();
        if (trimmed && !trimmed.startsWith("#") && trimmed.includes("=")) {
          const idx = trimmed.indexOf("=");
          const key = trimmed.slice(0, idx).trim();
          let val = trimmed.slice(idx + 1).trim();
          if ((val.startsWith('"') && val.endsWith('"')) || (val.startsWith("'") && val.endsWith("'"))) {
            val = val.slice(1, -1);
          }
          if (val && (!envVars[key] || envVars[key] === "")) {
            envVars[key] = val;
          }
        }
      }
    }
  } catch (e) {}
}

function resolveCpanelUser() {
  const explicit = (process.env.CPANEL_USER || envVars.CPANEL_USER || "").trim();
  if (explicit) return explicit;

  for (const cand of [
    process.env.DB_DATABASE_MAIN || envVars.DB_DATABASE_MAIN,
    process.env.WHATSAPP_DB || envVars.WHATSAPP_DB,
    process.env.DB_DATABASE || envVars.DB_DATABASE,
    process.env.DB_USERNAME || envVars.DB_USERNAME,
  ]) {
    const val = String(cand || "").trim();
    if (val && val.includes("_") && !["root", "laravel"].includes(val.toLowerCase())) {
      return val.slice(0, val.indexOf("_"));
    }
  }

  return candidateRoots[0] || "";
}

const cpanelUser = resolveCpanelUser();
const mainDatabase =
  process.env.DB_DATABASE_MAIN ||
  envVars.DB_DATABASE_MAIN ||
  process.env.WHATSAPP_DB ||
  envVars.WHATSAPP_DB ||
  process.env.DB_DATABASE ||
  envVars.DB_DATABASE ||
  (cpanelUser ? `${cpanelUser}_whatautomation` : "whatautomation");

const config = {
  debug: process.env.NODE_DEBUG === "true",
  cpanelUser,
  app_url: process.env.APP_URL || envVars.APP_URL || "http://localhost:8080/",
  email_cron_enabled: process.env.EMAIL_CRON_ENABLED !== "false" && envVars.EMAIL_CRON_ENABLED !== "false",
  email_cron_url: process.env.EMAIL_CRON_URL || envVars.EMAIL_CRON_URL || "",
  database: {
    connectionLimit: 100,
    host: process.env.DB_HOST || envVars.DB_HOST || "127.0.0.1",
    user: process.env.DB_USERNAME || envVars.DB_USERNAME || envVars.DB_USERNAME_admin || "root",
    password: process.env.DB_PASSWORD !== undefined
      ? process.env.DB_PASSWORD
      : (envVars.DB_PASSWORD !== undefined ? envVars.DB_PASSWORD : ""),
    database: mainDatabase,
    charset: "utf8mb4",
    debug: false,
    waitForConnections: true,
    multipleStatements: true,
  },
  cors: {
    origin: "*",
    optionsSuccessStatus: 200,
  },
};

export default config;
