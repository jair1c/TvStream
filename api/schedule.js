export default async function handler(req, res) {
  res.setHeader("Access-Control-Allow-Origin", "*");
  res.setHeader("Content-Type", "application/json");

  const type = req.query.type || "schedule";

  const API_KEY = "ocmzqgvwVNeL9NBPDHReGVwg78iZNI";
  const endpoints = {
    schedule: `https://ofutbol.jdoxx.com/api/shedule/${API_KEY}`,
    channels:  `https://ofutbol.jdoxx.com/api/channels/${API_KEY}`,
  };

  const url = endpoints[type] ?? endpoints.schedule;

  try {
    const response = await fetch(url, {
      headers: {
        "Accept": "application/json",
        "User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36",
        "Referer": "https://tv-stream-rho.vercel.app/",   // ← pon tu dominio real aquí
      },
    });

    const text = await response.text();

    // Verificar que la respuesta sea JSON válido
    try {
      const json = JSON.parse(text);
      return res.status(200).json(json);
    } catch {
      console.error("Respuesta no es JSON:", text.substring(0, 200));
      return res.status(502).json({ error: "La API devolvió una respuesta inválida" });
    }
  } catch (err) {
    console.error("Error fetch:", err.message);
    return res.status(500).json({ error: "No se pudo conectar con la API" });
  }
}
