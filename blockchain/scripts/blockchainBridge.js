import http from "node:http";
import fs from "node:fs";
import { ethers } from "ethers";

function sendJson(res, status, data) {
  res.writeHead(status, {
    "Content-Type": "application/json",
  });

  res.end(JSON.stringify(data, null, 2));
}

function readEnv() {
  const env = {};

  if (!fs.existsSync(".env")) {
    throw new Error(".env file not found");
  }

  const raw = fs.readFileSync(".env", "utf8");

  for (const line of raw.split(/\r?\n/)) {
    const t = line.trim();

    if (!t || t.startsWith("#") || !t.includes("=")) {
      continue;
    }

    const i = t.indexOf("=");
    const key = t.slice(0, i).trim();
    let val = t.slice(i + 1).trim();

    val = val.replace(/^["']|["']$/g, "");
    env[key] = val;
  }

  return env;
}

function requiredEnv(env, key) {
  if (!env[key] || String(env[key]).trim() === "") {
    throw new Error(`${key} is missing in .env`);
  }

  return String(env[key]).trim();
}

function normalizePrivateKey(privateKey) {
  const key = String(privateKey).trim();

  return key.startsWith("0x") ? key : "0x" + key;
}

function readBody(req) {
  return new Promise((resolve, reject) => {
    let body = "";

    req.on("data", chunk => {
      body += chunk;
    });

    req.on("end", () => {
      try {
        resolve(body ? JSON.parse(body) : {});
      } catch (e) {
        reject(new Error("Invalid JSON body"));
      }
    });

    req.on("error", reject);
  });
}

const env = readEnv();

const RPC_URL = requiredEnv(env, "ETH_RPC_URL");
const PRIVATE_KEY = normalizePrivateKey(requiredEnv(env, "ETH_PRIVATE_KEY"));
const CONTRACT_ADDRESS = ethers.getAddress(requiredEnv(env, "ETH_CONTRACT_ADDRESS"));

const NETWORK = env.ETH_NETWORK || "sepolia";
const CHAIN_ID = env.ETH_CHAIN_ID || "11155111";
const CONFIRMATIONS = Number(env.ETH_CONFIRMATIONS || 1);

const abi = [
  "function owner() view returns (address)",
  "function registerCertificate(string certificateId, bytes32 certHash)",
  "function verifyCertificate(string certificateId, bytes32 certHash) view returns (bool)",
  "function getCertificate(string certificateId) view returns (bytes32,uint256,bool)"
];

const provider = new ethers.JsonRpcProvider(RPC_URL);
const wallet = new ethers.Wallet(PRIVATE_KEY, provider);
const contract = new ethers.Contract(CONTRACT_ADDRESS, abi, wallet);

const server = http.createServer(async (req, res) => {
  try {
    if (req.method === "GET" && req.url === "/health") {
      const owner = await contract.owner();

      return sendJson(res, 200, {
        success: true,
        wallet: wallet.address,
        owner,
        wallet_is_owner: owner.toLowerCase() === wallet.address.toLowerCase(),
        smart_contract: CONTRACT_ADDRESS,
        network: NETWORK,
        chain_id: CHAIN_ID
      });
    }

    if (req.method === "POST" && req.url === "/hash") {
      const body = await readBody(req);
      const canonicalJson = String(body.canonical_json || "");

      if (!canonicalJson) {
        return sendJson(res, 422, {
          success: false,
          error: "canonical_json is required"
        });
      }

      const hash = ethers.keccak256(ethers.toUtf8Bytes(canonicalJson));

      return sendJson(res, 200, {
        success: true,
        hash
      });
    }

    if (req.method === "POST" && req.url === "/register") {
      const body = await readBody(req);

      const certificateId = String(body.certificate_id || "").trim();
      const certificateHash = String(body.certificate_hash || "").trim();

      if (!certificateId) {
        return sendJson(res, 422, {
          success: false,
          error: "certificate_id is required"
        });
      }

      if (!ethers.isHexString(certificateHash, 32)) {
        return sendJson(res, 422, {
          success: false,
          error: "certificate_hash must be bytes32 hex"
        });
      }

      const tx = await contract.registerCertificate(certificateId, certificateHash);
      const receipt = await tx.wait(CONFIRMATIONS);
      const verified = await contract.verifyCertificate(certificateId, certificateHash);

      return sendJson(res, 200, {
        success: true,
        certificate_id: certificateId,
        cert_key: ethers.keccak256(ethers.toUtf8Bytes(certificateId)),
        certificate_hash: certificateHash,
        tx_hash: tx.hash,
        block_number: String(receipt.blockNumber),
        gas_used: receipt.gasUsed.toString(),
        smart_contract: CONTRACT_ADDRESS,
        network: NETWORK,
        chain_id: CHAIN_ID,
        method: "registerCertificate",
        id_type: "string",
        verified
      });
    }

    if (req.method === "POST" && req.url === "/verify") {
      const body = await readBody(req);

      const certificateId = String(body.certificate_id || "").trim();
      const certificateHash = String(body.certificate_hash || "").trim();

      if (!certificateId) {
        return sendJson(res, 422, {
          success: false,
          verified: false,
          error: "certificate_id is required"
        });
      }

      if (!ethers.isHexString(certificateHash, 32)) {
        return sendJson(res, 422, {
          success: false,
          verified: false,
          error: "certificate_hash must be bytes32 hex"
        });
      }

      const verified = await contract.verifyCertificate(certificateId, certificateHash);

      return sendJson(res, 200, {
        success: true,
        verified,
        certificate_id: certificateId,
        certificate_hash: certificateHash,
        smart_contract: CONTRACT_ADDRESS,
        network: NETWORK,
        chain_id: CHAIN_ID
      });
    }

    return sendJson(res, 404, {
      success: false,
      error: "Not found"
    });

  } catch (e) {
    return sendJson(res, 500, {
      success: false,
      error: e.shortMessage || e.reason || e.message || String(e)
    });
  }
});

server.listen(7357, "127.0.0.1", () => {
  console.log("CertChain blockchain bridge running on http://127.0.0.1:7357");
  console.log("Wallet:", wallet.address);
  console.log("Contract:", CONTRACT_ADDRESS);
});