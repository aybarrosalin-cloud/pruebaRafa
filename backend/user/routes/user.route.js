//donde estaran mis rutas de modulo usuarios

import express from "express";

const userController = require("../controllers/user.controller");

const router = express;

router.get("/users", userController.getUsers);

router.post("/users", userController.saveUser);

router.put("/users/:id", (req, res) =>
  userController.updateUser(req.params.id),
);

router.delete("/delete-users/:id", (req, res) =>
  userController.deleteUser(req.params.id),
);

export default router;
