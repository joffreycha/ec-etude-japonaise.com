package ec.etudejaponaise.repositories;

import org.springframework.data.jpa.repository.JpaRepository;

import ec.etudejaponaise.models.News;

public interface NewsRepository extends JpaRepository<News, Long> {

}
