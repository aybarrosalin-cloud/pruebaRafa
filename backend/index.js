import express from "express";
const app = express();
const port = process.env.DBPORT || 3000;

app.use(express.json());
//CRUD
//solo esxiste get, post, put y delete
app.get("/", (req, res) => {
  res.send("Ay dio mio");
});

app.listen(port, () => {
  //escucha el puerto
  console.log(`Servidor corriendo`);
});
